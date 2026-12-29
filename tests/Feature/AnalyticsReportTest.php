<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AnalyticsReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Role::findOrCreate('admin', 'web');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_analytics_report_uses_real_paid_orders_and_order_snapshots(): void
    {
        Carbon::setTestNow('2026-12-29 12:00:00');

        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('admin');

        $paidOrder = $this->makeOrder('completed', 'delivery', 'AN-PAID-001');
        OrderItem::create([
            'order_id' => $paidOrder->id,
            'food_name_snapshot' => 'Chicken Shawarma',
            'quantity' => 2,
            'unit_price' => 125,
            'line_total' => 250,
        ]);
        Payment::create([
            'order_id' => $paidOrder->id,
            'method' => 'cash',
            'amount' => 250,
            'collected_by' => $admin->id,
            'idempotency_key' => 'analytics-test-payment-001',
            'collected_at' => now(),
        ]);

        $this->makeOrder('cancelled', 'dinein', 'AN-CANCEL-001');

        $this->actingAs($admin)
            ->get(route('admin.analytics.index', [
                'start_date' => '2026-12-29',
                'end_date' => '2026-12-29',
            ]))
            ->assertOk()
            ->assertSee('250.00')
            ->assertSee('Chicken Shawarma')
            ->assertSee('50.0%')
            ->assertSee('Delivery');
    }

    public function test_analytics_page_is_restricted_to_administrators(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($user)
            ->get(route('admin.analytics.index'))
            ->assertForbidden();
    }

    private function makeOrder(string $status, string $type, string $number): Order
    {
        return Order::create([
            'order_number' => $number,
            'customer_name' => 'Analytics Customer',
            'customer_phone' => '+963900000000',
            'type' => $type,
            'status' => $status,
            'payment_status' => $status === 'completed' ? 'paid' : 'unpaid',
            'payment_method' => $status === 'completed' ? 'cash' : null,
            'subtotal' => 250,
            'discount_total' => 0,
            'delivery_fee' => $type === 'delivery' ? 200 : 0,
            'total' => $type === 'delivery' ? 450 : 250,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
