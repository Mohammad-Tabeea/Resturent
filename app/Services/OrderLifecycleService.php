<?php

namespace App\Services;

use App\Events\OrderStatusChanged;
use App\Models\ActiveTableAssignment;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderLifecycleService
{
    private const TRANSITIONS = [
        'received' => ['preparing'],
        'preparing' => ['ready'],
        'ready' => ['served', 'out_for_delivery'],
        'out_for_delivery' => ['delivered'],
        'served' => [],
        'delivered' => [],
        'completed' => [],
        'cancelled' => [],
    ];

    public function transition(Order $order, User $actor, string $toStatus, ?string $reason = null): Order
    {
        return DB::transaction(function () use ($order, $actor, $toStatus, $reason) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);
            $this->ensureCanTransition($order, $actor, $toStatus);

            $fromStatus = $order->status;
            $order->status = $toStatus;
            $order->save();

            if ($toStatus === 'out_for_delivery' && $order->deliveryAssignment) {
                $order->deliveryAssignment->update([
                    'accepted_at' => $order->deliveryAssignment->accepted_at ?? now(),
                    'picked_up_at' => now(),
                ]);
            }

            if ($toStatus === 'delivered' && $order->deliveryAssignment) {
                $order->deliveryAssignment->update(['delivered_at' => now()]);
            }

            $this->recordStatusChange($order, $actor, $fromStatus, $toStatus, $reason);
            $this->dispatchStatusChangedAfterCommit($order->id, $fromStatus, $toStatus);

            return $order->fresh(['items', 'table', 'deliveryAssignment']);
        }, 3);
    }

    public function completeWithCashPayment(Order $order, User $actor): Order
    {
        return DB::transaction(function () use ($order, $actor) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (!$actor->hasAnyRole(['admin', 'manager', 'cashier'])) {
                throw new AuthorizationException('You are not allowed to collect payment for this order.');
            }

            $requiredStatus = $order->type === 'dinein' ? 'served' : 'delivered';

            if ($order->status !== $requiredStatus) {
                throw ValidationException::withMessages([
                    'status' => "The order must be {$requiredStatus} before it can be completed.",
                ]);
            }

            if ($order->payment_status !== 'unpaid' || $order->payment()->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'This order has already been paid.',
                ]);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'method' => 'cash',
                'amount' => $order->total,
                'collected_by' => $actor->id,
                'idempotency_key' => (string) Str::uuid(),
                'collected_at' => now(),
            ]);

            $fromStatus = $order->status;
            $order->update([
                'payment_status' => 'paid',
                'payment_method' => 'cash',
                'status' => 'completed',
            ]);

            $this->recordStatusChange(
                $order,
                $actor,
                $fromStatus,
                'completed',
                'Cash payment collected.',
                ['payment_id' => $payment->id, 'amount' => (string) $payment->amount]
            );
            $this->dispatchStatusChangedAfterCommit($order->id, $fromStatus, 'completed');

            ActiveTableAssignment::query()
                ->where('order_id', $order->id)
                ->delete();

            return $order->fresh(['items', 'payment', 'statusHistory', 'table']);
        }, 3);
    }

    public function cancel(Order $order, User $actor, string $reason): Order
    {
        return DB::transaction(function () use ($order, $actor, $reason) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (!$actor->hasAnyRole(['admin', 'manager'])) {
                throw new AuthorizationException('You are not allowed to cancel this order.');
            }

            if (!in_array($order->status, ['received', 'preparing', 'ready'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'This order can no longer be cancelled at its current stage.',
                ]);
            }

            if ($order->payment_status === 'paid' || $order->payment()->exists()) {
                throw ValidationException::withMessages([
                    'payment' => 'A paid order cannot be cancelled.',
                ]);
            }

            $fromStatus = $order->status;
            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => $actor->id,
                'cancellation_reason' => $reason,
            ]);

            $this->recordStatusChange($order, $actor, $fromStatus, 'cancelled', $reason);
            $this->dispatchStatusChangedAfterCommit($order->id, $fromStatus, 'cancelled');

            ActiveTableAssignment::query()
                ->where('order_id', $order->id)
                ->delete();

            return $order->fresh(['items', 'statusHistory', 'table']);
        }, 3);
    }

    private function ensureCanTransition(Order $order, User $actor, string $toStatus): void
    {
        $allowedTargets = self::TRANSITIONS[$order->status] ?? [];

        if (!in_array($toStatus, $allowedTargets, true)) {
            throw ValidationException::withMessages([
                'status' => 'This order status transition is not allowed.',
            ]);
        }

        $isAdminOrManager = $actor->hasAnyRole(['admin', 'manager']);

        // Every delivery transition requires a real courier assignment,
        // including transitions performed by an administrator or manager.
        if (in_array($toStatus, ['out_for_delivery', 'delivered'], true)) {
            $assignment = $order->deliveryAssignment;

            if (!$assignment || !$assignment->courier_user_id) {
                throw ValidationException::withMessages([
                    'delivery_assignment' => 'A courier must be assigned before the delivery can proceed.',
                ]);
            }
        }

        $allowed = match ($toStatus) {
            'preparing', 'ready' => $isAdminOrManager || $actor->hasRole('chef'),
            'served' => $order->type === 'dinein'
                && ($isAdminOrManager || $actor->hasRole('waiter')),
            'out_for_delivery' => $order->type === 'delivery'
                && (
                    $isAdminOrManager
                    || (
                        $actor->hasRole('delivery')
                        && (int) $order->deliveryAssignment?->courier_user_id === (int) $actor->id
                    )
                ),
            'delivered' => $order->type === 'delivery'
                && (
                    $isAdminOrManager
                    || (
                        $actor->hasRole('delivery')
                        && (int) $order->deliveryAssignment?->courier_user_id === (int) $actor->id
                    )
                ),
            default => false,
        };

        if (!$allowed) {
            throw new AuthorizationException('You are not allowed to perform this order status transition.');
        }
    }

    private function dispatchStatusChangedAfterCommit(int $orderId, string $fromStatus, string $toStatus): void
    {
        DB::afterCommit(static function () use ($orderId, $fromStatus, $toStatus): void {
            $order = Order::query()->with('user')->find($orderId);
            if ($order) {
                OrderStatusChanged::dispatch($order, $fromStatus, $toStatus);
            }
        });
    }

    private function recordStatusChange(
        Order $order,
        User $actor,
        string $fromStatus,
        string $toStatus,
        ?string $reason = null,
        array $metadata = []
    ): void {
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'changed_by' => $actor->id,
            'reason' => $reason,
            'metadata' => $metadata ?: null,
            'created_at' => now(),
        ]);
    }
}
