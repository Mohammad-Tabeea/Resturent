@extends('admin.layouts.admin')
@section('title', 'Menu items | Foodia')
@section('section-name', 'Menu items')
@section('content')
<header class="admin-page-heading"><div><h1>Menu items</h1><p>Browse the dishes currently available in the restaurant.</p></div></header>
<section class="card"><div class="card-body">
    <div class="table-responsive"><table class="table table-hover align-middle">
        <thead><tr><th>Item</th><th>Base price</th><th>Category</th><th>Availability</th></tr></thead>
        <tbody>
        @forelse($foods as $food)
            <tr>
                <td><strong>{{ $food->name }}</strong><div class="small text-muted">#{{ $food->id }}</div></td>
                <td>{{ number_format((float) $food->price, 2) }}</td>
                <td>{{ $food->category->name ?? 'Uncategorised' }}</td>
                <td><span class="badge {{ $food->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($food->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-5">No menu items have been added yet.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <p class="small text-muted mt-3 mb-0">Menu editing actions will appear here once their controller routes are connected.</p>
</div></section>
@endsection