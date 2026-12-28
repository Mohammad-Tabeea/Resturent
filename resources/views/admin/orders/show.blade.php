@extends('admin.layouts.admin')
@section('title', 'Order details | Foodia')
@section('section-name', 'Order details')
@section('content')
<header class="admin-page-heading">
    <div><h1>Order #{{ $order->id }}</h1><p>Placed {{ $order->created_at?->format('d M Y, H:i') }}</p></div>
    <a href="{{ route('show_orders') }}" class="btn btn-outline-secondary">Back to orders</a>
</header>
<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Customer</div><div class="fw-bold mt-2">{{ $order->user->name ?? $order->customer_name ?? 'Guest' }}</div><div class="small text-muted">{{ $order->customer_phone ?? ($order->user->phone ?? '—') }}</div></div></section></div>
    <div class="col-md-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Order type</div><div class="fw-bold mt-2">{{ ucfirst($order->type ?? '—') }}</div><div class="small text-muted">{{ $order->delivery_address ?? 'Restaurant table order' }}</div></div></section></div>
    <div class="col-md-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Order total</div><div class="kpi-value">{{ number_format((float) $order->total, 2) }}</div><span class="badge text-bg-light">{{ ucfirst($order->payment_status ?? 'unpaid') }}</span></div></section></div>
</div>
<section class="card">
    <div class="card-body">
        <h5 class="mb-3">Items in this order</h5>
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Item</th><th>Quantity</th><th>Unit price</th><th>Line total</th></tr></thead>
            <tbody>
            @foreach($order->items as $item)
                <tr><td>{{ $item->food->name ?? $item->food_name_snapshot ?? 'Removed item' }}</td><td>{{ $item->quantity }}</td><td>{{ number_format((float) ($item->unit_price ?? $item->price ?? 0), 2) }}</td><td>{{ number_format((float) ($item->line_total ?? (($item->unit_price ?? $item->price ?? 0) * $item->quantity)), 2) }}</td></tr>
            @endforeach
            </tbody>
        </table></div>
    </div>
</section>
@endsection