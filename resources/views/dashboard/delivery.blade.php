@extends('components.layouts.dashboard')
@section('title', 'Delivery workspace | Foodia')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h2>Delivery workspace</h2>
        <p style="color:var(--role-muted);margin:-8px 0 0">Your assigned orders, delivery addresses and handoff progress.</p>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-light text-dark border">{{ $activeAssignments->count() }} active</span>
        <span class="badge bg-light text-dark border">{{ $completedAssignments->count() }} completed</span>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<section class="mb-5">
    <h3 class="h5 mb-3">My active deliveries</h3>
    @forelse($activeAssignments as $assignment)
        @php($order = $assignment->order)
        <article class="card mb-3 p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                <div>
                    <strong>Order {{ $order->order_number }}</strong>
                    <div class="small text-muted">Assigned {{ $assignment->assigned_at?->format('d M Y, H:i') ?? '—' }}</div>
                </div>
                <span class="badge bg-light text-dark align-self-start">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="small text-muted">Customer</div>
                    <div class="fw-semibold">{{ $order->customer_name }}</div>
                    <a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Delivery address</div>
                    <div class="fw-semibold">{{ $order->delivery_address }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Order total · Cash to collect</div>
                    <div class="fw-semibold">{{ number_format((float) $order->total, 2) }} SYP</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Items</div>
                    <div>{{ $order->items->sum('quantity') }} item(s)</div>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                @if($order->status === 'ready')
                    <form method="POST" action="{{ route('orders.transition', $order) }}">
                        @csrf
                        <input type="hidden" name="status" value="out_for_delivery">
                        <button class="btn btn-primary" type="submit">Start delivery</button>
                    </form>
                @elseif($order->status === 'out_for_delivery')
                    <form method="POST" action="{{ route('orders.transition', $order) }}">
                        @csrf
                        <input type="hidden" name="status" value="delivered">
                        <button class="btn btn-success" type="submit">Confirm customer handoff</button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="card p-4 text-center">
            <strong>No active deliveries</strong>
            <p class="mb-0 text-muted">New assignments from the restaurant will appear here.</p>
        </div>
    @endforelse
</section>

<section>
    <h3 class="h5 mb-3">Delivery history</h3>
    <div class="card p-3 p-md-4">
        @forelse($completedAssignments as $assignment)
            <div class="d-flex flex-wrap justify-content-between gap-2 py-2 border-bottom">
                <div>
                    <strong>{{ $assignment->order->order_number }}</strong>
                    <div class="small text-muted">{{ $assignment->order->customer_name }} · {{ $assignment->order->delivery_address }}</div>
                </div>
                <div class="text-end">
                    <span class="badge bg-light text-dark">{{ ucfirst($assignment->order->status) }}</span>
                    <div class="small text-muted">{{ $assignment->delivered_at?->format('d M Y, H:i') ?? '—' }}</div>
                </div>
            </div>
        @empty
            <p class="text-muted mb-0">Completed deliveries will appear here.</p>
        @endforelse
    </div>
</section>
@endsection
