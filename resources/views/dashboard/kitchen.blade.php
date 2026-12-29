@extends('components.layouts.dashboard')
@section('title', 'Kitchen display | Foodia')
@section('content')
<style>
    .kds-header{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:22px}
    .kds-header p{color:var(--role-muted);margin:0}
    .kds-meta{display:flex;align-items:center;gap:12px;color:var(--role-muted);font-size:13px}
    .kds-refresh{border:1px solid #d8d6cf;background:#fff;border-radius:10px;padding:9px 14px;font-weight:600;color:#263b32}
    .kds-board{display:grid;grid-template-columns:repeat(3,minmax(280px,1fr));gap:16px;align-items:start;overflow-x:auto;padding-bottom:8px}
    .kds-lane{background:#eeeee9;border:1px solid #e1e1da;border-radius:16px;padding:12px;min-height:320px}
    .kds-lane-head{display:flex;justify-content:space-between;align-items:center;padding:5px 4px 13px}
    .kds-lane-head h3{font-size:15px;font-weight:800;margin:0;color:#263b32}
    .kds-count{background:#fff;border-radius:999px;padding:3px 9px;font-size:12px;font-weight:700;color:#263b32}
    .kds-order{background:#fff;border:1px solid #e4e3dc;border-radius:13px;padding:15px;margin-bottom:12px;box-shadow:0 3px 12px rgba(30,40,32,.04)}
    .kds-order-top{display:flex;justify-content:space-between;gap:10px;align-items:flex-start}
    .kds-order-number{font-weight:800;font-size:15px;color:#202923}
    .kds-order-time{font-size:12px;color:#7a817a;margin-top:3px}
    .kds-tag{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;border-radius:6px;padding:5px 7px;background:#f2eee8;color:#8a4c32;white-space:nowrap}
    .kds-customer{font-size:12px;color:#69736c;margin:12px 0}
    .kds-items{border-top:1px solid #eee;padding-top:10px}
    .kds-item{display:flex;gap:9px;padding:7px 0}
    .kds-qty{flex:0 0 28px;height:28px;border-radius:8px;background:#263b32;color:#fff;display:grid;place-items:center;font-weight:800;font-size:12px}
    .kds-item-name{font-weight:700;color:#29342d;font-size:13px}
    .kds-item-detail{font-size:12px;color:#7a817a;margin-top:2px}
    .kds-instruction{background:#fff6e9;border-left:3px solid #c47b3d;padding:8px 10px;margin-top:8px;border-radius:0 8px 8px 0;font-size:12px;color:#704d2f}
    .kds-action{width:100%;border:0;border-radius:9px;padding:10px 12px;margin-top:13px;font-weight:700;color:#fff;background:#a94f32}
    .kds-action--ready{background:#263b32}
    .kds-empty{padding:24px 12px;text-align:center;color:#81877f;font-size:13px;background:rgba(255,255,255,.55);border-radius:10px}
    @media(max-width:900px){.kds-board{grid-template-columns:repeat(3,minmax(270px,82vw))}}
</style>

<header class="kds-header">
    <div>
        <h2>Kitchen display</h2>
        <p>Live order queue · Prioritised by oldest incoming order</p>
    </div>
    <div class="kds-meta">
        <span>Updated {{ $lastUpdated->format('H:i:s') }}</span>
        <button type="button" class="kds-refresh" onclick="window.location.reload()">Refresh now</button>
    </div>
</header>

<div class="kds-board">
    @php($lanes = [
        'received' => ['title' => 'New orders', 'next' => 'preparing', 'button' => 'Start preparation'],
        'preparing' => ['title' => 'In preparation', 'next' => 'ready', 'button' => 'Mark ready'],
        'ready' => ['title' => 'Ready for service', 'next' => null, 'button' => null],
    ])
    @foreach($lanes as $status => $lane)
        @php($laneOrders = $ordersByStatus->get($status, collect()))
        <section class="kds-lane">
            <div class="kds-lane-head">
                <h3>{{ $lane['title'] }}</h3>
                <span class="kds-count">{{ $laneOrders->count() }}</span>
            </div>
            @forelse($laneOrders as $order)
                <article class="kds-order">
                    <div class="kds-order-top">
                        <div>
                            <div class="kds-order-number">{{ $order->order_number }}</div>
                            <div class="kds-order-time">{{ $order->created_at?->diffForHumans() }} · {{ $order->created_at?->format('H:i') }}</div>
                        </div>
                        <span class="kds-tag">{{ $order->type === 'dinein' ? 'Dine in' : 'Delivery' }}</span>
                    </div>
                    <div class="kds-customer">
                        {{ $order->customer_name }}
                        @if($order->type === 'dinein' && $order->table)
                            · Table {{ $order->table->name }}
                        @elseif($order->type === 'delivery')
                            · Delivery order
                        @endif
                    </div>
                    <div class="kds-items">
                        @foreach($order->items as $item)
                            <div class="kds-item">
                                <span class="kds-qty">{{ $item->quantity }}×</span>
                                <div>
                                    <div class="kds-item-name">{{ $item->food_name_snapshot }}</div>
                                    @if($item->size_name_snapshot)
                                        <div class="kds-item-detail">Size: {{ $item->size_name_snapshot }}</div>
                                    @endif
                                    @if($item->customizations_snapshot)
                                        @foreach($item->customizations_snapshot as $key => $value)
                                            <div class="kds-item-detail">{{ is_string($key) ? ucfirst(str_replace('_', ' ', $key)).': ' : '' }}{{ is_array($value) ? implode(', ', $value) : $value }}</div>
                                        @endforeach
                                    @endif
                                    @if($item->special_instructions)
                                        <div class="kds-instruction">Note: {{ $item->special_instructions }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($lane['next'])
                        <form method="POST" action="{{ route('orders.transition', $order) }}">
                            @csrf
                            <input type="hidden" name="status" value="{{ $lane['next'] }}">
                            <button type="submit" class="kds-action {{ $lane['next'] === 'ready' ? 'kds-action--ready' : '' }}">{{ $lane['button'] }}</button>
                        </form>
                    @else
                        <div class="kds-item-detail" style="margin-top:12px">Waiting for waiter or assigned courier.</div>
                    @endif
                </article>
            @empty
                <div class="kds-empty">No orders in this stage.</div>
            @endforelse
        </section>
    @endforeach
</div>

<script>
    window.setTimeout(function () {
        window.location.reload();
    }, 20000);
</script>
@endsection
