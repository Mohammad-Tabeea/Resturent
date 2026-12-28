@extends('admin.layouts.admin')
@section('title', 'Offers | Foodia')
@section('section-name', 'Offers')
@section('content')
<header class="admin-page-heading"><div><h1>Product offers</h1><p>Create a percentage discount, then activate it when you're ready.</p></div></header>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="card mb-4"><div class="card-body">
    <h5 class="mb-3">Create an offer</h5>
    <form method="POST" action="{{ route('admin.offers.store') }}" class="row g-3">
        @csrf
        <div class="col-md-4"><label class="form-label" for="offer-title">Offer name</label><input id="offer-title" class="form-control" name="title" value="{{ old('title') }}" required maxlength="255"></div>
        <div class="col-md-4"><label class="form-label" for="offer-food">Menu item</label><select id="offer-food" class="form-select" name="foods[]" required><option value="">Choose one item</option>@foreach($foods as $food)<option value="{{ $food->id }}" @selected(old('foods.0') == $food->id)>{{ $food->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label" for="offer-discount">Discount %</label><input id="offer-discount" class="form-control" type="number" name="discount_percentage" min="1" max="99" step="0.01" value="{{ old('discount_percentage') }}" required></div>
        <div class="col-md-2"><label class="form-label" for="offer-end">Ends at</label><input id="offer-end" class="form-control" type="datetime-local" name="end_date" value="{{ old('end_date') }}" required></div>
        <div class="col-12"><label class="form-label" for="offer-description">Description <span class="text-muted fw-normal">(optional)</span></label><textarea id="offer-description" class="form-control" name="description" rows="2">{{ old('description') }}</textarea></div>
        <div class="col-12"><button class="btn btn-primary">Save as inactive</button></div>
    </form>
</div></section>
<section class="card"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">Offer history</h5><span class="small text-muted">Offers remain here for audit history</span></div>
    <div class="table-responsive"><table class="table table-hover align-middle">
        <thead><tr><th>Offer</th><th>Menu item</th><th>Discount</th><th>Period</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($offers as $offer)
            <tr>
                <td><strong>{{ $offer->title }}</strong><div class="small text-muted">{{ $offer->description }}</div></td>
                <td>{{ $offer->foods->first()?->name ?? 'Item unavailable' }}</td>
                <td><strong>{{ number_format($offer->discount_percentage, 2) }}%</strong></td>
                <td><div>{{ $offer->start_date?->format('d M Y, H:i') ?? 'Not activated' }}</div><div class="small text-muted">Until {{ $offer->end_date?->format('d M Y, H:i') ?? '—' }}</div></td>
                <td>
                    @if($offer->cancelled_at)<span class="badge text-bg-secondary">Cancelled</span>
                    @elseif($offer->is_active && $offer->end_date && $offer->end_date->isFuture())<span class="badge text-bg-success">Active</span>
                    @elseif($offer->is_active)<span class="badge text-bg-warning">Expired</span>
                    @else<span class="badge text-bg-light">Inactive</span>@endif
                </td>
                <td class="text-nowrap">
                    @if(!$offer->is_active && !$offer->cancelled_at && $offer->end_date && $offer->end_date->isFuture())
                        <form method="POST" action="{{ route('admin.offers.activate', $offer) }}" class="d-inline">@csrf<button class="btn btn-sm btn-success">Activate</button></form>
                    @elseif($offer->is_active && !$offer->cancelled_at && $offer->end_date && $offer->end_date->isFuture())
                        <form method="POST" action="{{ route('admin.offers.cancel', $offer) }}" class="d-inline" onsubmit="return confirm('Cancel this offer immediately?')">@csrf<button class="btn btn-sm btn-outline-danger">Cancel</button></form>
                    @else<span class="small text-muted">No actions</span>@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-5">No offers created yet.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    {{ $offers->links() }}
</div></section>
@endsection