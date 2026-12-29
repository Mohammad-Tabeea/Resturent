<?php

namespace App\Services;

use App\Models\DeliveryAssignment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeliveryAssignmentService
{
    public function assign(Order $order, User $courier, User $assignedBy): DeliveryAssignment
    {
        return DB::transaction(function () use ($order, $courier, $assignedBy) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (!$assignedBy->hasAnyRole(['admin', 'manager'])) {
                throw new AuthorizationException('You are not allowed to assign delivery orders.');
            }

            if ($order->type !== 'delivery' || $order->status !== 'ready') {
                throw ValidationException::withMessages([
                    'order' => 'Only ready delivery orders can be assigned to a courier.',
                ]);
            }

            if ($courier->status !== 'active' || !$courier->hasRole('delivery')) {
                throw ValidationException::withMessages([
                    'courier_user_id' => 'Select an active user with the delivery role.',
                ]);
            }

            $assignment = DeliveryAssignment::query()
                ->where('order_id', $order->id)
                ->lockForUpdate()
                ->first();

            if ($assignment && $assignment->courier_user_id !== null) {
                throw ValidationException::withMessages([
                    'courier_user_id' => 'This order has already been assigned. Reassignment is not available.',
                ]);
            }

            if (!$assignment) {
                $assignment = new DeliveryAssignment(['order_id' => $order->id]);
            }

            $assignment->fill([
                'courier_user_id' => $courier->id,
                'assigned_by' => $assignedBy->id,
                'assigned_at' => now(),
                'accepted_at' => null,
                'picked_up_at' => null,
                'delivered_at' => null,
            ]);
            $assignment->save();

            return $assignment->fresh(['order', 'courier', 'assignedBy']);
        }, 3);
    }
}
