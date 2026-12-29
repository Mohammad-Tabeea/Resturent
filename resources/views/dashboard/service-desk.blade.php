@extends('components.layouts.dashboard')
@section('title', 'Service desk | Foodia')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2"><h2>Service desk</h2>@if(auth()->user()->hasAnyRole(['admin', 'manager', 'waiter']))<a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">Manage reservations</a>@endif</div>
<p style="color:var(--role-muted);margin:-12px 0 22px">Dine-in handoff and full cash collection.</p>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

@if(auth()->user()->hasAnyRole(['admin', 'manager', 'waiter']))
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h3 class="h5 mb-0">Ready for table service</h3>
        <span class="badge bg-light text-dark border">{{ $readyDineInOrders->count() }} waiting</span>
    </div>
    <div class="row g-3">
        @forelse($readyDineInOrders as $order)
            <div class="col-xl-6">
                <article class="card h-100 p-3 p-md-4">
                    <div class="d-flex justify-content-between gap-2">
                        <div><strong>{{ $order->order_number }}</strong><div class="small text-muted">{{ $order->customer_name }} · {{ $order->created_at?->diffForHumans() }}</div></div>
                        <span class="badge bg-light text-dark align-self-start">Table {{ $order->table?->name ?? '—' }}</span>
                    </div>
                    <div class="mt-3">
                        @foreach($order->items as $item)
                            <div class="d-flex justify-content-between gap-3 py-1">
                                <span>{{ $item->quantity }}× {{ $item->food_name_snapshot }}{{ $item->size_name_snapshot ? ' · '.$item->size_name_snapshot : '' }}</span>
                                <span class="text-muted">{{ number_format((float) $item->line_total, 2) }}</span>
                            </div>
                            @if($item->special_instructions)<div class="small text-muted mb-2">Note: {{ $item->special_instructions }}</div>@endif
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2">
                        <strong>{{ number_format((float) $order->total, 2) }} SYP</strong>
                        <form method="POST" action="{{ route('orders.transition', $order) }}">
                            @csrf
                            <input type="hidden" name="status" value="served">
                            <button class="btn btn-success" type="submit">Confirm served</button>
                        </form>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="card p-4 text-center"><strong>No dine-in orders waiting</strong><p class="text-muted mb-0">Orders marked ready by the kitchen will appear here.</p></div></div>
        @endforelse
    </div>
</section>
@endif

@if(auth()->user()->hasAnyRole(['admin', 'manager', 'cashier']))
<section>
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h3 class="h5 mb-0">Cash collection</h3>
        <span class="badge bg-light text-dark border">{{ $paymentOrders->count() }} unpaid</span>
    </div>
    <div class="row g-3">
        @forelse($paymentOrders as $order)
            <div class="col-xl-6">
                <article class="card h-100 p-3 p-md-4">
                    <div class="d-flex justify-content-between gap-2">
                        <div><strong>{{ $order->order_number }}</strong><div class="small text-muted">{{ $order->customer_name }} · {{ $order->customer_phone }}</div></div>
                        <span class="badge bg-light text-dark align-self-start">{{ $order->type === 'dinein' ? 'Dine in' : 'Delivery' }}</span>
                    </div>
                    <div class="small text-muted mt-3">
                        @if($order->type === 'dinein')
                            Table {{ $order->table?->name ?? '—' }} · Served
                        @else
                            {{ $order->delivery_address }} · Delivered
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-3">
                        <div><div class="small text-muted">Full cash amount</div><strong>{{ number_format((float) $order->total, 2) }} SYP</strong></div>
                        <form method="POST" action="{{ route('orders.complete', $order) }}" onsubmit="return confirm('Confirm full cash collection for this order?')">
                            @csrf
                            <button class="btn btn-primary" type="submit">Collect cash and complete</button>
                        </form>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12"><div class="card p-4 text-center"><strong>No payments waiting</strong><p class="text-muted mb-0">Orders appear here after they are served or delivered.</p></div></div>
        @endforelse
    </div>
</section>
@endif
@endsection
