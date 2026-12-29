@extends('admin.layouts.admin')
@section('title', 'Analytics | Foodia')
@section('section-name', 'Analytics')
@section('content')
<header class="admin-page-heading">
    <div><h1>Analytics</h1><p>Restaurant performance based on recorded orders and cash payments.</p></div>
</header>
<section class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.analytics.index') }}" class="row g-3 align-items-end">
            <div class="col-sm-5 col-lg-4"><label class="form-label" for="start_date">From</label><input class="form-control" type="date" id="start_date" name="start_date" value="{{ $startDate }}" required></div>
            <div class="col-sm-5 col-lg-4"><label class="form-label" for="end_date">To</label><input class="form-control" type="date" id="end_date" name="end_date" value="{{ $endDate }}" min="{{ $startDate }}" required></div>
            <div class="col-sm-2"><button class="btn btn-primary w-100" type="submit">Apply</button></div>
        </form>
        @if($errors->any())<div class="alert alert-danger mt-3 mb-0">{{ $errors->first() }}</div>@endif
    </div>
</section>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Cash revenue collected</div><div class="kpi-value">{{ number_format($report['revenue'], 2) }} <small>SYP</small></div>@if(is_null($report['revenue_change']))<div class="kpi-note">No previous paid period for comparison</div>@else<div class="kpi-note">{{ $report['revenue_change'] > 0 ? '+' : '' }}{{ number_format($report['revenue_change'], 1) }}% vs previous period</div>@endif</div></section></div>
    <div class="col-sm-6 col-xl-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Orders placed</div><div class="kpi-value">{{ number_format($report['orders']) }}</div>@if(is_null($report['orders_change']))<div class="kpi-note">No previous period for comparison</div>@else<div class="kpi-note">{{ $report['orders_change'] > 0 ? '+' : '' }}{{ number_format($report['orders_change'], 1) }}% vs previous period</div>@endif</div></section></div>
    <div class="col-sm-6 col-xl-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Average paid order value</div><div class="kpi-value">{{ number_format($report['average_order_value'], 2) }} <small>SYP</small></div><div class="kpi-note">{{ number_format($report['paid_orders']) }} paid order(s)</div></div></section></div>
    <div class="col-sm-6 col-xl-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Completed orders</div><div class="kpi-value">{{ number_format($report['completed_orders']) }}</div><div class="kpi-note">Operationally completed in selected order period</div></div></section></div>
    <div class="col-sm-6 col-xl-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Cancelled orders</div><div class="kpi-value">{{ number_format($report['cancelled_orders']) }}</div><div class="kpi-note">{{ number_format($report['cancellation_rate'], 1) }}% of orders placed in this period</div></div></section></div>
    <div class="col-sm-6 col-xl-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Previous period revenue</div><div class="kpi-value">{{ number_format($report['previous_revenue'], 2) }} <small>SYP</small></div><div class="kpi-note">{{ number_format($report['previous_orders']) }} orders placed in the previous equal-length period</div></div></section></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-xl-8"><section class="card h-100"><div class="card-body"><div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">Daily cash revenue</h5><span class="small text-muted">SYP</span></div><div style="height:300px"><canvas id="revenueChart" role="img" aria-label="Daily cash revenue chart"></canvas></div></div></section></div>
    <div class="col-xl-4"><section class="card h-100"><div class="card-body"><h5 class="mb-3">Orders by type</h5><div style="height:300px"><canvas id="orderTypeChart" role="img" aria-label="Orders by type chart"></canvas></div></div></section></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-xl-7"><section class="card h-100"><div class="card-body"><h5 class="mb-3">Best-selling dishes</h5><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Dish</th><th class="text-end">Units sold</th><th class="text-end">Item sales</th></tr></thead><tbody>@forelse($report['best_selling_items'] as $item)<tr><td class="fw-semibold">{{ $item['name'] }}</td><td class="text-end">{{ number_format($item['quantity']) }}</td><td class="text-end">{{ number_format($item['revenue'], 2) }} SYP</td></tr>@empty<tr><td colspan="3" class="text-center text-muted py-4">No paid item sales in this period.</td></tr>@endforelse</tbody></table></div></div></section></div>
    <div class="col-xl-5"><section class="card h-100"><div class="card-body"><h5 class="mb-3">Order status breakdown</h5>@forelse($report['orders_by_status'] as $status)<div class="d-flex justify-content-between align-items-center py-2 border-bottom"><span>{{ $status['label'] }}</span><strong>{{ number_format($status['value']) }}</strong></div>@empty<p class="text-muted mb-0">No orders in this period.</p>@endforelse</div></section></div>
</div>
<p class="small text-muted mt-3 mb-0">Reporting rules: revenue and average order value use recorded cash payments by collection date. Order counts and cancellation rate use order creation date. Best-selling dishes include completed orders with recorded payments and use the item-name and price snapshots saved at checkout.</p>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const revenueLabels = @json($report['daily_revenue']->pluck('label')->values());
    const revenueValues = @json($report['daily_revenue']->pluck('revenue')->values());
    const typeLabels = @json(collect($report['orders_by_type'])->pluck('label')->values());
    const typeValues = @json(collect($report['orders_by_type'])->pluck('value')->values());
    const revenueCanvas = document.getElementById('revenueChart');
    if (revenueCanvas && window.Chart) {
        new Chart(revenueCanvas, {type:'line',data:{labels:revenueLabels,datasets:[{label:'Cash revenue',data:revenueValues,borderColor:'#a94f32',backgroundColor:'rgba(169, 79, 50, 0.12)',fill:true,tension:0.3,pointRadius:2}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
    }
    const typeCanvas = document.getElementById('orderTypeChart');
    if (typeCanvas && window.Chart) {
        new Chart(typeCanvas, {type:'doughnut',data:{labels:typeLabels,datasets:[{data:typeValues,backgroundColor:['#a94f32','#263b32','#d6a77a']}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}}}});
    }
});
</script>
@endsection
