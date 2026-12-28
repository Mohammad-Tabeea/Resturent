@extends('admin.layouts.admin')
@section('title', 'Menu items | Foodia')
@section('section-name', 'Menu items')
@section('content')
<header class="admin-page-heading">
    <div><h1>Menu items</h1><p>Keep your menu accurate and up to date.</p></div>
    <a href="{{ route('create_food') }}" class="btn btn-primary"><i class="fa fa-plus me-2"></i>Add item</a>
</header>
<section class="card"><div class="card-body">
    <div class="table-responsive"><table class="table table-hover align-middle">
        <thead><tr><th>Item</th><th>Price</th><th>Category</th><th>Availability</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($foods as $food)
            <tr>
                <td><strong>{{ $food->name }}</strong><div class="small text-muted">#{{ $food->id }}</div></td>
                <td>{{ number_format((float) $food->price, 2) }}</td>
                <td>{{ $food->category->name ?? 'Uncategorised' }}</td>
                <td><span class="badge {{ $food->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($food->status) }}</span></td>
                <td class="text-nowrap">
                    <a href="{{ route('edit_food', $food->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form action="{{ route('deleteFood', $food->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this menu item?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-5">No menu items have been added yet.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div></section>
@endsection