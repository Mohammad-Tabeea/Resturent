@extends('admin.layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Product Offers</h2>
        <p class="text-muted mb-0">Create percentage discounts and activate them manually.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3">Create offer</h5>
        <form method="POST" action="{{ route('admin.offers.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Offer title</label>
                <input class="form-control" name="title" value="{{ old('title') }}" required maxlength="255">
            </div>
            <div class="col-md-4">
                <label class="form-label">Product</label>
                <select class="form-select" name="foods[]" required>
                    <option value="">Choose one product</option>
                    @foreach($foods as $food)
                        <option value="{{ $food->id }}" @selected(old('foods.0') == $food->id)>{{ $food->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Discount %</label>
                <input class="form-control" type="number" name="discount_percentage" min="1" max="99" step="0.01" value="{{ old('discount_percentage') }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Ends at</label>
                <input class="form-control" type="datetime-local" name="end_date" value="{{ old('end_date') }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="2">{{ old('description') }}</textarea>
            </div>
            <div class="col-12">
                <button class="btn btn-primary">Create inactive offer</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Offer history</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Offer</th><th>Product</th><th>Discount</th><th>Period</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse($offers as $offer)
                    <tr>
                        <td><strong>{{ $offer->title }}</strong><div class="small text-muted">{{ $offer->description }}</div></td>
                        <td>{{ $offer->foods->first()?->name ?? 'Product unavailable' }}</td>
                        <td>{{ number_format($offer->discount_percentage, 2) }}%</td>
                        <td>
                            <div>Start: {{ $offer->start_date?->format('Y-m-d H:i') ?? 'Not activated' }}</div>
                            <div>End: {{ $offer->end_date?->format('Y-m-d H:i') ?? '—' }}</div>
                        </td>
                        <td>
                            @if($offer->cancelled_at)
                                <span class="badge bg-secondary">Cancelled</span>
                            @elseif($offer->is_active && $offer->end_date && $offer->end_date->isFuture())
                                <span class="badge bg-success">Active</span>
                            @elseif($offer->is_active)
                                <span class="badge bg-warning text-dark">Expired</span>
                            @else
                                <span class="badge bg-light text-dark">Inactive</span>
                            @endif
                        </td>
                        <td>
                            @if(!$offer->is_active && !$offer->cancelled_at && $offer->end_date && $offer->end_date->isFuture())
                                <form method="POST" action="{{ route('admin.offers.activate',$offer) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Activate now</button>
                                </form>
                            @elseif($offer->is_active && !$offer->cancelled_at && $offer->end_date && $offer->end_date->isFuture())
                                <form method="POST" action="{{ route('admin.offers.cancel',$offer) }}" class="d-inline" onsubmit="return confirm('Cancel this offer immediately?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            @else
                                <span class="text-muted small">No actions</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No offers created yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $offers->links() }}
    </div>
</div>
@endsection
