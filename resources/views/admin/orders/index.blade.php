@extends('admin.layouts.admin')
@section('title', 'Delivery orders | Foodia')
@section('section-name', 'Delivery orders')
@section('content')
<header class="admin-page-heading">
    <div><h1>Delivery orders</h1><p>Dispatch ready orders and track every assigned courier.</p></div>
</header>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Order</th><th>Customer</th><th>Address</th><th>Total</th><th>Status</th><th>Courier</th><th>Placed</th><th></th></tr></thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}<div class="small text-muted">{{ $order->customer_phone }}</div></td>
                        <td style="min-width:180px">{{ $order->delivery_address }}</td>
                        <td><strong>{{ number_format((float) $order->total, 2) }} SYP</strong></td>
                        <td><span class="badge text-bg-light">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span></td>
                        <td>{{ $order->deliveryAssignment?->courier?->name ?? 'Unassigned' }}</td>
                        <td>{{ $order->created_at?->format('d M Y, H:i') }}</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">Manage</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">No delivery orders to display yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    </div>
</section>
@endsection
