@extends('admin.layouts.admin')
@section('title', 'Reservations | Foodia')
@section('section-name', 'Reservations')
@section('content')
<header class="admin-page-heading"><div><h1>Reservations</h1><p>Confirm guest bookings while preventing overlapping table time slots.</p></div></header>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<section class="card mb-4"><div class="card-body">
    <h5 class="mb-3">Create reservation</h5>
    <form method="POST" action="{{ route('reservations.store') }}" class="row g-3">
        @csrf
        <div class="col-md-6"><label class="form-label" for="guest_name">Guest name</label><input class="form-control" id="guest_name" name="guest_name" value="{{ old('guest_name') }}" required></div>
        <div class="col-md-6"><label class="form-label" for="guest_phone">Phone</label><input class="form-control" id="guest_phone" name="guest_phone" value="{{ old('guest_phone') }}" required></div>
        <div class="col-md-4"><label class="form-label" for="restaurant_table_id">Table</label><select class="form-select" id="restaurant_table_id" name="restaurant_table_id" required><option value="">Choose table</option>@foreach($tables as $table)<option value="{{ $table->id }}" @selected(old('restaurant_table_id') == $table->id)>{{ $table->name }} · {{ $table->capacity }} seats</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label" for="party_size">Party size</label><input class="form-control" id="party_size" name="party_size" type="number" min="1" max="100" value="{{ old('party_size', 2) }}" required></div>
        <div class="col-md-3"><label class="form-label" for="starts_at">Starts at</label><input class="form-control" id="starts_at" name="starts_at" type="datetime-local" min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('starts_at') }}" required></div>
        <div class="col-md-3"><label class="form-label" for="ends_at">Ends at</label><input class="form-control" id="ends_at" name="ends_at" type="datetime-local" min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('ends_at') }}" required></div>
        <div class="col-12"><button class="btn btn-primary" type="submit" {{ $tables->isEmpty() ? 'disabled' : '' }}>Confirm reservation</button>@if($tables->isEmpty())<span class="small text-muted ms-2">Create an active table first.</span>@endif</div>
    </form>
</div></section>
<section class="card"><div class="card-body">
    <h5 class="mb-3">Reservation history</h5>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Guest</th><th>Table</th><th>Party</th><th>Time</th><th>Booked by</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($reservations as $reservation)
            <tr>
                <td>{{ $reservation->guest_name }}<div class="small text-muted">{{ $reservation->guest_phone }}</div></td>
                <td>{{ $reservation->table?->name ?? '—' }}</td>
                <td>{{ $reservation->party_size }}</td>
                <td>{{ $reservation->starts_at->format('d M Y, H:i') }}<div class="small text-muted">until {{ $reservation->ends_at->format('H:i') }}</div></td>
                <td>{{ $reservation->creator?->name ?? '—' }}</td>
                <td><span class="badge {{ $reservation->status === 'confirmed' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($reservation->status) }}</span></td>
                <td>@if($reservation->status === 'confirmed')<form method="POST" action="{{ route('reservations.cancel', $reservation) }}" onsubmit="return confirm('Cancel this reservation?')">@csrf<button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button></form>@endif</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No reservations recorded.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div></section>
@endsection
