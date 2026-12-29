@extends('admin.layouts.admin')
@section('title', 'Table management | Foodia')
@section('section-name', 'Table management')
@section('content')
<header class="admin-page-heading"><div><h1>Table management</h1><p>Manage seating capacity, active availability and current occupancy.</p></div></header>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<section class="card mb-4"><div class="card-body">
    <h5 class="mb-3">Add a restaurant table</h5>
    <form method="POST" action="{{ route('admin.tables.store') }}" class="row g-3 align-items-end">
        @csrf
        <div class="col-md-6"><label class="form-label" for="new_table_name">Table name</label><input class="form-control" id="new_table_name" name="name" value="{{ old('name') }}" placeholder="e.g. Terrace 1" required></div>
        <div class="col-md-3"><label class="form-label" for="new_table_capacity">Seats</label><input class="form-control" id="new_table_capacity" name="capacity" type="number" min="1" max="100" value="{{ old('capacity', 2) }}" required></div>
        <div class="col-md-3"><button class="btn btn-primary w-100" type="submit">Add table</button></div>
    </form>
</div></section>
<div class="row g-3">
    @forelse($tables as $table)
        <div class="col-xl-6"><section class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div><h5 class="mb-1">{{ $table->name }}</h5><div class="small text-muted">{{ $table->capacity }} seats</div></div>
                @if($table->activeAssignment)<span class="badge text-bg-warning">Occupied</span>@elseif($table->is_active)<span class="badge text-bg-success">Available</span>@else<span class="badge text-bg-secondary">Inactive</span>@endif
            </div>
            @if($table->activeAssignment)<p class="small text-muted">Current order: {{ $table->activeAssignment->order?->order_number ?? 'Active assignment' }} · {{ ucfirst($table->activeAssignment->order?->status ?? 'occupied') }}</p>@endif
            @if($table->reservations->isNotEmpty())<div class="small text-muted mb-3">{{ $table->reservations->count() }} upcoming confirmed reservation(s). Next: {{ $table->reservations->first()->starts_at->format('d M, H:i') }}</div>@endif
            <form method="POST" action="{{ route('admin.tables.update', $table) }}" class="row g-2 align-items-end">
                @csrf
                @method('PUT')
                <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="{{ $table->name }}" required></div>
                <div class="col-md-3"><label class="form-label">Seats</label><input class="form-control" type="number" name="capacity" min="1" max="100" value="{{ $table->capacity }}" required></div>
                <div class="col-md-3"><input type="hidden" name="is_active" value="0"><label class="form-label d-block">Availability</label><label class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($table->is_active)> <span class="form-check-label">Active</span></label></div>
                <div class="col-12"><button class="btn btn-outline-secondary btn-sm" type="submit">Save changes</button></div>
            </form>
            <p class="small text-muted mt-3 mb-0">Tables are deactivated rather than deleted so historical orders and reservations remain intact.</p>
        </div></section></div>
    @empty
        <div class="col-12"><section class="card p-4 text-center text-muted">No restaurant tables have been created yet.</section></div>
    @endforelse
</div>
@endsection
