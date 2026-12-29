@extends('components.layouts.dashboard')
@section('title', 'Manager workspace | Foodia')
@section('content')
<h2>Manager workspace</h2>
<p style="color:var(--role-muted);margin:-12px 0 22px">Coordinate delivery dispatch and monitor orders ready for handoff.</p>
<div class="cards">
    <a class="card" href="{{ route('admin.orders.index') }}" style="text-decoration:none"><strong>Delivery orders</strong><p>Assign active couriers and follow delivery progress.</p></a>
    <a class="card" href="{{ route('kitchen.index') }}" style="text-decoration:none"><strong>Kitchen display</strong><p>Monitor incoming orders and preparation progress.</p></a>
    <a class="card" href="{{ route('service-desk.index') }}" style="text-decoration:none"><strong>Service desk</strong><p>Serve dine-in orders and record full cash payments.</p></a>
    <a class="card" href="{{ route('admin.tables.index') }}" style="text-decoration:none"><strong>Table management</strong><p>Manage seating, occupancy and active availability.</p></a>
    <a class="card" href="{{ route('reservations.index') }}" style="text-decoration:none"><strong>Reservations</strong><p>Confirm guest bookings and manage time slots.</p></a>
</div>
@endsection
