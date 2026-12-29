<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class KitchenDisplayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['admin', 'manager', 'chef', 'user'] as $role) {
            Role::findOrCreate($role, 'web');
        }
    }

    public function test_kitchen_display_shows_active_orders_and_snapshot_item_details(): void
    {
        $chef = $this->userWithRole('chef');
        $activeOrder = $this->makeOrder('received', 'KDS-NEW-001');
        OrderItem::create([
            'order_id' => $activeOrder->id,
            'food_name_snapshot' => 'Grilled Chicken',
            'size_name_snapshot' => 'Large',
            'quantity' => 2,
            'unit_price' => 150,
            'line_total' => 300,
            'special_instructions' => 'No onions',
        ]);
        $this->makeOrder('completed', 'KDS-DONE-001');

        $this->actingAs($chef)
            ->get(route('kitchen.index'))
            ->assertOk()
            ->assertSee('KDS-NEW-001')
            ->assertSee('Grilled Chicken')
            ->assertSee('No onions')
            ->assertDontSee('KDS-DONE-001');
    }

    public function test_chef_can_advance_an_order_through_the_kitchen_stages(): void
    {
        $chef = $this->userWithRole('chef');
        $order = $this->makeOrder('received', 'KDS-FLOW-001');

        $this->actingAs($chef)
            ->post(route('orders.transition', $order), ['status' => 'preparing'])
            ->assertRedirect();

        $this->assertSame('preparing', $order->fresh()->status);

        $this->post(route('orders.transition', $order), ['status' => 'ready'])
            ->assertRedirect();

        $this->assertSame('ready', $order->fresh()->status);
    }

    public function test_regular_customer_cannot_open_the_kitchen_display(): void
    {
        $customer = $this->userWithRole('user');

        $this->actingAs($customer)
            ->get(route('kitchen.index'))
            ->assertForbidden();
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole($role);

        return $user;
    }

    private function makeOrder(string $status, string $number): Order
    {
        return Order::create([
            'order_number' => $number,
            'customer_name' => 'Kitchen Customer',
            'customer_phone' => '+963900000000',
            'type' => 'dinein',
            'status' => $status,
            'payment_status' => 'unpaid',
            'subtotal' => 300,
            'discount_total' => 0,
            'delivery_fee' => 0,
            'total' => 300,
        ]);
    }
}
