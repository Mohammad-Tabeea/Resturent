<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ServiceDeskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['admin', 'manager', 'waiter', 'cashier', 'user'] as $role) {
            Role::findOrCreate($role, 'web');
        }
    }

    public function test_waiter_sees_ready_dine_in_orders_but_not_delivery_or_finished_orders(): void
    {
        $waiter = $this->userWithRole('waiter');
        $readyDineIn = $this->makeOrder('dinein', 'ready', 'DESK-DINEIN-READY');
        $readyDelivery = $this->makeOrder('delivery', 'ready', 'DESK-DELIVERY-READY');
        $servedDineIn = $this->makeOrder('dinein', 'served', 'DESK-DINEIN-SERVED');

        $this->actingAs($waiter)
            ->get(route('service-desk.index'))
            ->assertOk()
            ->assertSee($readyDineIn->order_number)
            ->assertDontSee($readyDelivery->order_number)
            ->assertDontSee($servedDineIn->order_number);
    }

    public function test_waiter_can_confirm_a_ready_dine_in_order_as_served(): void
    {
        $waiter = $this->userWithRole('waiter');
        $order = $this->makeOrder('dinein', 'ready', 'DESK-WAITER-FLOW');

        $this->actingAs($waiter)
            ->post(route('orders.transition', $order), ['status' => 'served'])
            ->assertRedirect();

        $this->assertSame('served', $order->fresh()->status);
    }

    public function test_cashier_can_collect_full_cash_for_a_delivered_order(): void
    {
        $cashier = $this->userWithRole('cashier');
        $order = $this->makeOrder('delivery', 'delivered', 'DESK-CASHIER-FLOW');

        $this->actingAs($cashier)
            ->get(route('service-desk.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Collect cash &amp; complete');

        $this->post(route('orders.complete', $order))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => 'cash',
            'amount' => '450.00',
            'collected_by' => $cashier->id,
        ]);
    }

    public function test_regular_customer_cannot_open_service_desk(): void
    {
        $customer = $this->userWithRole('user');

        $this->actingAs($customer)
            ->get(route('service-desk.index'))
            ->assertForbidden();
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole($role);

        return $user;
    }

    private function makeOrder(string $type, string $status, string $number): Order
    {
        return Order::create([
            'order_number' => $number,
            'customer_name' => 'Service Desk Customer',
            'customer_phone' => '+963900000000',
            'type' => $type,
            'status' => $status,
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'subtotal' => 250,
            'discount_total' => 0,
            'delivery_fee' => $type === 'delivery' ? 200 : 0,
            'total' => $type === 'delivery' ? 450 : 250,
            'delivery_address' => $type === 'delivery' ? 'Damascus Test Address' : null,
        ]);
    }
}
