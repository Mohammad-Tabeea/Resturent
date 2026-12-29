<?php

namespace Tests\Feature;

use App\Models\DeliveryAssignment;
use App\Models\Order;
use App\Models\User;
use App\Services\DeliveryAssignmentService;
use App\Services\OrderLifecycleService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DeliveryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['admin', 'manager', 'delivery', 'chef'] as $role) {
            Role::findOrCreate($role, 'web');
        }
    }

    public function test_manager_can_assign_a_ready_delivery_order_to_an_active_courier(): void
    {
        $manager = $this->userWithRole('manager');
        $courier = $this->userWithRole('delivery');
        $order = $this->makeDeliveryOrder();

        $assignment = app(DeliveryAssignmentService::class)->assign($order, $courier, $manager);

        $this->assertSame($courier->id, $assignment->courier_user_id);
        $this->assertSame($manager->id, $assignment->assigned_by);
        $this->assertNotNull($assignment->assigned_at);
        $this->assertDatabaseHas('delivery_assignments', [
            'order_id' => $order->id,
            'courier_user_id' => $courier->id,
        ]);
    }

    public function test_an_order_cannot_be_assigned_to_a_second_courier(): void
    {
        $this->expectException(ValidationException::class);

        $manager = $this->userWithRole('admin');
        $firstCourier = $this->userWithRole('delivery');
        $secondCourier = $this->userWithRole('delivery');
        $order = $this->makeDeliveryOrder();

        $service = app(DeliveryAssignmentService::class);
        $service->assign($order, $firstCourier, $manager);
        $service->assign($order->fresh(), $secondCourier, $manager);
    }

    public function test_non_delivery_order_cannot_be_assigned(): void
    {
        $this->expectException(ValidationException::class);

        $manager = $this->userWithRole('admin');
        $courier = $this->userWithRole('delivery');
        $order = Order::create([
            'order_number' => 'ORD-DINEIN-TEST',
            'customer_name' => 'Test Customer',
            'customer_phone' => '+963900000000',
            'type' => 'dinein',
            'status' => 'ready',
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'subtotal' => 100,
            'discount_total' => 0,
            'delivery_fee' => 0,
            'total' => 100,
        ]);

        app(DeliveryAssignmentService::class)->assign($order, $courier, $manager);
    }

    public function test_courier_can_only_see_their_own_delivery_workspace(): void
    {
        $courier = $this->userWithRole('delivery');
        $otherCourier = $this->userWithRole('delivery');
        $ownOrder = $this->makeDeliveryOrder('out_for_delivery');
        $otherOrder = $this->makeDeliveryOrder('out_for_delivery');

        DeliveryAssignment::create([
            'order_id' => $ownOrder->id,
            'courier_user_id' => $courier->id,
            'assigned_at' => now(),
        ]);
        DeliveryAssignment::create([
            'order_id' => $otherOrder->id,
            'courier_user_id' => $otherCourier->id,
            'assigned_at' => now(),
        ]);

        $this->actingAs($courier)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($ownOrder->order_number)
            ->assertDontSee($otherOrder->order_number);
    }


    public function test_assigned_courier_can_start_the_delivery_and_pickup_is_timestamped(): void
    {
        $courier = $this->userWithRole('delivery');
        $order = $this->makeDeliveryOrder();

        DeliveryAssignment::create([
            'order_id' => $order->id,
            'courier_user_id' => $courier->id,
            'assigned_at' => now(),
        ]);

        app(OrderLifecycleService::class)->transition($order, $courier, 'out_for_delivery');

        $this->assertSame('out_for_delivery', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->deliveryAssignment->accepted_at);
        $this->assertNotNull($order->fresh()->deliveryAssignment->picked_up_at);
    }

    public function test_courier_cannot_start_another_couriers_delivery(): void
    {
        $this->expectException(AuthorizationException::class);

        $courier = $this->userWithRole('delivery');
        $assignedCourier = $this->userWithRole('delivery');
        $order = $this->makeDeliveryOrder();

        DeliveryAssignment::create([
            'order_id' => $order->id,
            'courier_user_id' => $assignedCourier->id,
            'assigned_at' => now(),
        ]);

        app(OrderLifecycleService::class)->transition($order, $courier, 'out_for_delivery');
    }

    public function test_manager_cannot_start_a_delivery_without_a_courier_assignment(): void
    {
        $this->expectException(ValidationException::class);

        $manager = $this->userWithRole('manager');
        $order = $this->makeDeliveryOrder();

        app(OrderLifecycleService::class)->transition($order, $manager, 'out_for_delivery');
    }

    public function test_admin_cannot_mark_a_delivery_delivered_without_a_courier_assignment(): void
    {
        $this->expectException(ValidationException::class);

        $admin = $this->userWithRole('admin');
        $order = $this->makeDeliveryOrder('out_for_delivery');

        app(OrderLifecycleService::class)->transition($order, $admin, 'delivered');
    }

    public function test_inactive_delivery_user_cannot_receive_an_assignment(): void
    {
        $this->expectException(ValidationException::class);

        $manager = $this->userWithRole('manager');
        $courier = $this->userWithRole('delivery');
        $courier->update(['status' => 'inactive']);

        app(DeliveryAssignmentService::class)->assign($this->makeDeliveryOrder(), $courier, $manager);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole($role);

        return $user;
    }

    private function makeDeliveryOrder(string $status = 'ready'): Order
    {
        return Order::create([
            'order_number' => 'ORD-' . strtoupper(bin2hex(random_bytes(6))),
            'customer_name' => 'Delivery Customer',
            'customer_phone' => '+963900000000',
            'type' => 'delivery',
            'status' => $status,
            'payment_status' => 'unpaid',
            'payment_method' => 'cash',
            'subtotal' => 125,
            'discount_total' => 0,
            'delivery_fee' => 200,
            'total' => 325,
            'delivery_address' => 'Damascus - Test Street',
        ]);
    }
}
