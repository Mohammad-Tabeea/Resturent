@extends('admin.layouts.admin')
@section('title', 'Orders | Foodia')
@section('section-name', 'Orders')
@section('content')
<header class="admin-page-heading">
    <div><h1>Orders</h1><p>Review incoming orders and their current status.</p></div>
</header>
<section class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Order</th><th>Customer</th><th>Type</th><th>Total</th><th>Status</th><th>Placed</th><th></th></tr></thead>
                <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->user->name ?? $order->customer_name ?? 'Guest' }}</td>
                        <td>{{ ucfirst($order->type ?? '—') }}</td>
                        <td><strong>{{ number_format((float) $order->total, 2) }}</strong></td>
                        <td><span class="badge text-bg-light">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span></td>
                        <td>{{ $order->created_at?->format('d M Y, H:i') }}</td>
                        <td><a href="{{ url('/admin/orders/' . $order->id) }}" class="btn btn-sm btn-outline-secondary">Details</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No orders to display yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection