<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AnalyticsReportService
{
    public function build(Carbon $from, Carbon $to): array
    {
        $orders = Order::query()->whereBetween('created_at', [$from, $to]);
        $orderCount = (clone $orders)->count();
        $completedOrders = (clone $orders)->where('status', 'completed')->count();
        $cancelledOrders = (clone $orders)->where('status', 'cancelled')->count();

        $payments = Payment::query()->whereBetween('collected_at', [$from, $to]);
        $revenue = (float) (clone $payments)->sum('amount');
        $paidOrderCount = (clone $payments)->count();
        $averageOrderValue = $paidOrderCount > 0 ? $revenue / $paidOrderCount : 0;

        $periodDays = $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1;
        $previousFrom = $from->copy()->subDays($periodDays);
        $previousTo = $from->copy()->subSecond();

        $previousRevenue = (float) Payment::query()
            ->whereBetween('collected_at', [$previousFrom, $previousTo])
            ->sum('amount');
        $previousOrderCount = Order::query()
            ->whereBetween('created_at', [$previousFrom, $previousTo])
            ->count();

        $dailyRows = Payment::query()
            ->whereBetween('collected_at', [$from, $to])
            ->selectRaw('DATE(collected_at) as report_day, SUM(amount) as revenue')
            ->groupBy('report_day')
            ->orderBy('report_day')
            ->get()
            ->keyBy('report_day');

        $dailyRevenue = collect(CarbonPeriod::create(
            $from->copy()->startOfDay(),
            $to->copy()->startOfDay()
        ))->map(function (Carbon $day) use ($dailyRows) {
            $key = $day->toDateString();

            return [
                'date' => $key,
                'label' => $day->format('d M'),
                'revenue' => round((float) ($dailyRows->get($key)->revenue ?? 0), 2),
            ];
        });

        $ordersByType = (clone $orders)
            ->select('type', DB::raw('COUNT(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type');

        $ordersByStatus = (clone $orders)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $bestSellingItems = OrderItem::query()
            ->select('food_name_snapshot')
            ->selectRaw('SUM(quantity) as quantity_sold, SUM(line_total) as item_revenue')
            ->whereHas('order', function ($query) use ($from, $to) {
                $query->where('status', 'completed')
                    ->whereHas('payment', fn ($paymentQuery) => $paymentQuery
                        ->whereBetween('collected_at', [$from, $to]));
            })
            ->groupBy('food_name_snapshot')
            ->orderByDesc('quantity_sold')
            ->limit(8)
            ->get()
            ->map(fn (OrderItem $item) => [
                'name' => $item->food_name_snapshot,
                'quantity' => (int) $item->quantity_sold,
                'revenue' => round((float) $item->item_revenue, 2),
            ]);

        return [
            'orders' => $orderCount,
            'completed_orders' => $completedOrders,
            'cancelled_orders' => $cancelledOrders,
            'cancellation_rate' => $orderCount > 0 ? round(($cancelledOrders / $orderCount) * 100, 1) : 0,
            'revenue' => round($revenue, 2),
            'paid_orders' => $paidOrderCount,
            'average_order_value' => round($averageOrderValue, 2),
            'revenue_change' => $this->percentageChange($revenue, $previousRevenue),
            'orders_change' => $this->percentageChange($orderCount, $previousOrderCount),
            'daily_revenue' => $dailyRevenue,
            'orders_by_type' => $this->normalizeBreakdown($ordersByType),
            'orders_by_status' => $this->normalizeBreakdown($ordersByStatus),
            'best_selling_items' => $bestSellingItems,
            'previous_revenue' => round($previousRevenue, 2),
            'previous_orders' => $previousOrderCount,
        ];
    }

    private function percentageChange(float|int $current, float|int $previous): ?float
    {
        if ($previous == 0) {
            return null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function normalizeBreakdown(Collection $breakdown): array
    {
        return $breakdown->map(fn ($total, $key) => [
            'label' => str_replace('_', ' ', ucfirst((string) $key)),
            'value' => (int) $total,
        ])->values()->all();
    }
}
