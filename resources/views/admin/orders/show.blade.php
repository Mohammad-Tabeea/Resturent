@extends('admin.layouts.admin')
@section('title', 'Delivery order details | Foodia')
@section('section-name', 'Delivery order details')
@section('content')
<header class="admin-page-heading">
    <div><h1>Order {{ $order->order_number }}</h1><p>Placed {{ $order->created_at?->format('d M Y, H:i') }}</p></div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back to delivery orders</a>
</header>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="row g-3 mb-4">
    <div class="col-md-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Customer</div><div class="fw-bold mt-2">{{ $order->customer_name }}</div><a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></div></section></div>
    <div class="col-md-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Delivery address</div><div class="fw-bold mt-2">{{ $order->delivery_address }}</div></div></section></div>
    <div class="col-md-4"><section class="card h-100"><div class="card-body"><div class="kpi-label">Order total</div><div class="kpi-value">{{ number_format((float) $order->total, 2) }} SYP</div><span class="badge text-bg-light">{{ ucfirst($order->payment_status) }}</span></div></section></div>
</div>
<section class="card mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <div><h5 class="mb-1">Courier assignment</h5><p class="text-muted mb-0">Manual dispatch is available when the kitchen marks the order ready.</p></div>
            <span class="badge text-bg-light align-self-start">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span>
        </div>
        @if($order->deliveryAssignment?->courier)
            <div class="p-3 rounded border">
                <strong>{{ $order->deliveryAssignment->courier->name }} {{ $order->deliveryAssignment->courier->last_name }}</strong>
                <div class="small text-muted">{{ $order->deliveryAssignment->courier->phone ?? 'No phone number' }}</div>
                <div class="small text-muted mt-2">Assigned {{ $order->deliveryAssignment->assigned_at?->format('d M Y, H:i') ?? '—' }}</div>
                @if($order->deliveryAssignment->picked_up_at)<div class="small text-muted">Picked up {{ $order->deliveryAssignment->picked_up_at->format('d M Y, H:i') }}</div>@endif
                @if($order->deliveryAssignment->delivered_at)<div class="small text-muted">Delivered {{ $order->deliveryAssignment->delivered_at->format('d M Y, H:i') }}</div>@endif
            </div>
        @elseif($order->status === 'ready')
            <form method="POST" action="{{ route('admin.orders.delivery-assignment', $order) }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-8">
                    <label class="form-label" for="courier_user_id">Available courier</label>
                    <select class="form-select" name="courier_user_id" id="courier_user_id" required>
                        <option value="">Choose a courier</option>
                        @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}">{{ $courier->name }} {{ $courier->last_name }}{{ $courier->phone ? ' · '.$courier->phone : '' }}</option>
                        @endforeach
                    </select>
                    @if($couriers->isEmpty())<small class="text-muted">No active delivery users are available. Activate a user and assign the delivery role first.</small>@endif
                </div>
                <div class="col-md-4"><button class="btn btn-primary w-100" type="submit" {{ $couriers->isEmpty() ? 'disabled' : '' }}>Assign courier</button></div>
            </form>
        @else
            <p class="text-muted mb-0">Assignment becomes available after the order reaches the ready stage.</p>
        @endif
    </div>
</section>
<section class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">Order items</h5>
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
<section class="card">
    <div class="card-body">
        <h5 class="mb-3">Order activity</h5>
        @forelse($order->statusHistory as $event)
            <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                <div><strong>{{ str_replace('_', ' ', ucfirst($event->to_status)) }}</strong><div class="small text-muted">{{ $event->reason ?? 'Status updated' }} · {{ $event->actor?->name ?? 'System' }}</div></div>
                <time class="small text-muted">{{ $event->created_at?->format('d M Y, H:i') }}</time>
            </div>
        @empty
            <p class="text-muted mb-0">No status activity recorded.</p>
        @endforelse
    </div>
</section>
@endsection
