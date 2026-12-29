<?php

namespace Tests\Feature;

use App\Models\ActiveTableAssignment;
use App\Models\DeliveryAssignment;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Services\OrderLifecycleService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class OrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['admin', 'manager', 'chef', 'waiter', 'delivery', 'cashier'] as $role) {
            Role::findOrCreate($role, 'web');
        }
    }

    public function test_chef_can_move_an_order_through_kitchen_stages(): void
    {
        $chef = $this->userWithRole('chef');
        $order = $this->makeOrder();

        $service = app(OrderLifecycleService::class);
        $service->transition($order, $chef, 'preparing');
        $service->transition($order->fresh(), $chef, 'ready');

        $this->assertSame('ready', $order->fresh()->status);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'from_status' => 'received',
            'to_status' => 'preparing',
        ]);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'from_status' => 'preparing',
            'to_status' => 'ready',
        ]);
    }

    public function test_order_cannot_skip_a_lifecycle_stage(): void
    {
        $this->expectException(ValidationException::class);

        $chef = $this->userWithRole('chef');
        $order = $this->makeOrder();

        app(OrderLifecycleService::class)->transition($order, $chef, 'ready');
    }

    public function test_waiter_cannot_mark_a_delivery_order_as_served(): void
    {
        $this->expectException(AuthorizationException::class);

        $waiter = $this->userWithRole('waiter');
        $order = $this->makeOrder(status: 'ready', type: 'delivery');

        app(OrderLifecycleService::class)->transition($order, $waiter, 'served');
    }

    public function test_assigned_courier_can_mark_delivery_as_delivered(): void
    {
        $courier = $this->userWithRole('delivery');
        $order = $this->makeOrder(status: 'out_for_delivery', type: 'delivery');

        DeliveryAssignment::create([
            'order_id' => $order->id,
            'courier_user_id' => $courier->id,
            'assigned_at' => now(),
        ]);

        app(OrderLifecycleService::class)->transition($order, $courier, 'delivered');

        $this->assertSame('delivered', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->deliveryAssignment->delivered_at);
    }

    public function test_cash_completion_is_atomic_and_releases_the_table(): void
    {
        $cashier = $this->userWithRole('cashier');
        $table = RestaurantTable::create([
            'name' => 'Test Table',
            'capacity' => 4,
            'is_active' => true,
        ]);
        $order = $this->makeOrder(status: 'served', type: 'dinein', table: $table);

        ActiveTableAssignment::create([
            'restaurant_table_id' => $table->id,
            'order_id' => $order->id,
            'assigned_by' => $cashier->id,
            'assigned_at' => now(),
        ]);

        app(OrderLifecycleService::class)->completeWithCashPayment($order, $cashier);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'completed',
            'payment_status' => 'paid',
            'payment_method' => 'cash',
        ]);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => 'cash',
            'amount' => '125.00',
            'collected_by' => $cashier->id,
        ]);
        $this->assertDatabaseMissing('active_table_assignments', [
            'restaurant_table_id' => $table->id,
        ]);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'from_status' => 'served',
            'to_status' => 'completed',
        ]);
    }

    public function test_cashier_cannot_complete_an_order_before_service_finishes(): void
    {
        $this->expectException(ValidationException::class);

        $cashier = $this->userWithRole('cashier');
        $order = $this->makeOrder(status: 'ready', type: 'dinein');

        app(OrderLifecycleService::class)->completeWithCashPayment($order, $cashier);
    }

    public function test_cancellation_records_reason_and_releases_the_table(): void
    {
        $admin = $this->userWithRole('admin');
        $table = RestaurantTable::create([
            'name' => 'Cancellation Table',
            'capacity' => 2,
            'is_active' => true,
        ]);
        $order = $this->makeOrder(table: $table);

        ActiveTableAssignment::create([
            'restaurant_table_id' => $table->id,
            'order_id' => $order->id,
            'assigned_by' => $admin->id,
            'assigned_at' => now(),
        ]);

        app(OrderLifecycleService::class)->cancel($order, $admin, 'Customer requested cancellation.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
            'cancelled_by' => $admin->id,
            'cancellation_reason' => 'Customer requested cancellation.',
        ]);
        $this->assertDatabaseMissing('active_table_assignments', [
            'restaurant_table_id' => $table->id,
        ]);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $order->id,
            'to_status' => 'cancelled',
            'reason' => 'Customer requested cancellation.',
        ]);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function makeOrder(
        string $status = 'received',
        string $type = 'dinein',
        ?RestaurantTable $table = null
    ): Order {
        return Order::create([
            'order_number' => 'ORD-' . strtoupper(bin2hex(random_bytes(6))),
            'customer_name' => 'Test Customer',
            'customer_phone' => '+963900000000',
            'type' => $type,
            'status' => $status,
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'restaurant_table_id' => $table?->id,
            'subtotal' => 125,
            'discount_total' => 0,
            'delivery_fee' => $type === 'delivery' ? 200 : 0,
            'total' => $type === 'delivery' ? 325 : 125,
        ]);
    }
}
