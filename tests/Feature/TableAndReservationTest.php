<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use App\Services\ReservationService;
use App\Services\TableManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class TableAndReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['admin', 'manager', 'waiter', 'user'] as $role) {
            Role::findOrCreate($role, 'web');
        }
    }

    public function test_admin_can_create_a_restaurant_table(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.tables.store'), ['name' => 'Terrace 4', 'capacity' => 4])
            ->assertRedirect();

        $this->assertDatabaseHas('restaurant_tables', [
            'name' => 'Terrace 4',
            'capacity' => 4,
            'is_active' => 1,
        ]);
    }

    public function test_occupied_table_cannot_be_deactivated(): void
    {
        $this->expectException(ValidationException::class);

        $table = RestaurantTable::create(['name' => 'Table 1', 'capacity' => 4, 'is_active' => true]);
        $order = Order::create([
            'order_number' => 'TABLE-OCCUPIED-001',
            'customer_name' => 'Table Guest',
            'customer_phone' => '+963900000000',
            'type' => 'dinein',
            'status' => 'received',
            'payment_status' => 'unpaid',
            'subtotal' => 100,
            'discount_total' => 0,
            'delivery_fee' => 0,
            'total' => 100,
            'restaurant_table_id' => $table->id,
        ]);

        \App\Models\ActiveTableAssignment::create([
            'restaurant_table_id' => $table->id,
            'order_id' => $order->id,
            'assigned_at' => now(),
        ]);

        app(TableManagementService::class)->update($table, [
            'name' => 'Table 1',
            'capacity' => 4,
            'is_active' => false,
        ]);
    }

    public function test_overlapping_confirmed_reservations_for_the_same_table_are_rejected(): void
    {
        $this->expectException(ValidationException::class);

        $waiter = $this->userWithRole('waiter');
        $table = RestaurantTable::create(['name' => 'Window 2', 'capacity' => 4, 'is_active' => true]);
        $service = app(ReservationService::class);

        $service->create($this->reservationData($table, '2027-01-02 18:00:00', '2027-01-02 19:00:00'), $waiter);
        $service->create($this->reservationData($table, '2027-01-02 18:30:00', '2027-01-02 19:30:00'), $waiter);
    }

    public function test_cancelling_a_reservation_releases_its_time_slot(): void
    {
        $waiter = $this->userWithRole('waiter');
        $table = RestaurantTable::create(['name' => 'Garden 1', 'capacity' => 4, 'is_active' => true]);
        $service = app(ReservationService::class);

        $reservation = $service->create(
            $this->reservationData($table, '2027-01-03 18:00:00', '2027-01-03 19:00:00'),
            $waiter
        );
        $service->cancel($reservation);

        $replacement = $service->create(
            $this->reservationData($table, '2027-01-03 18:30:00', '2027-01-03 19:30:00'),
            $waiter
        );

        $this->assertSame('cancelled', $reservation->fresh()->status);
        $this->assertSame('confirmed', $replacement->status);
    }

    public function test_customer_table_selection_lists_only_active_unoccupied_tables(): void
    {
        $customer = $this->userWithRole('user');
        $available = RestaurantTable::create(['name' => 'Available 1', 'capacity' => 2, 'is_active' => true]);
        $occupied = RestaurantTable::create(['name' => 'Occupied 1', 'capacity' => 4, 'is_active' => true]);
        RestaurantTable::create(['name' => 'Inactive 1', 'capacity' => 2, 'is_active' => false]);

        $order = Order::create([
            'order_number' => 'TABLE-AVAILABLE-TEST',
            'customer_name' => 'Existing Guest',
            'customer_phone' => '+963900000000',
            'type' => 'dinein',
            'status' => 'received',
            'payment_status' => 'unpaid',
            'subtotal' => 100,
            'discount_total' => 0,
            'delivery_fee' => 0,
            'total' => 100,
            'restaurant_table_id' => $occupied->id,
        ]);
        \App\Models\ActiveTableAssignment::create([
            'restaurant_table_id' => $occupied->id,
            'order_id' => $order->id,
            'assigned_at' => now(),
        ]);

        $this->actingAs($customer)
            ->get(route('tables.select'))
            ->assertOk()
            ->assertSee($available->name)
            ->assertDontSee($occupied->name)
            ->assertDontSee('Inactive 1');
    }


    public function test_checkout_preselects_a_valid_dine_in_table_from_the_availability_page(): void
    {
        $customer = $this->userWithRole('user');
        $table = RestaurantTable::create(['name' => 'Checkout Table', 'capacity' => 2, 'is_active' => true]);

        $this->actingAs($customer)
            ->get(route('checkout', ['type' => 'dinein', 'table_id' => $table->id]))
            ->assertOk()
            ->assertSee('value="dinein" checked', false)
            ->assertSee('value="' . $table->id . '" selected', false);
    }

    public function test_reservation_cannot_exceed_table_capacity(): void
    {
        $this->expectException(ValidationException::class);

        $waiter = $this->userWithRole('waiter');
        $table = RestaurantTable::create(['name' => 'Small Table', 'capacity' => 2, 'is_active' => true]);
        $data = $this->reservationData($table, '2027-01-04 18:00:00', '2027-01-04 19:00:00');
        $data['party_size'] = 3;

        app(ReservationService::class)->create($data, $waiter);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole($role);

        return $user;
    }

    private function reservationData(RestaurantTable $table, string $startsAt, string $endsAt): array
    {
        return [
            'restaurant_table_id' => $table->id,
            'guest_name' => 'Reservation Guest',
            'guest_phone' => '+963900000000',
            'party_size' => 3,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ];
    }
}
