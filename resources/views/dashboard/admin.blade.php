@extends('components.layouts.dashboard')
@section('title', 'Administration | Foodia')
@section('content')
<h2>Administration</h2>
<p style="color:var(--role-muted);margin:-12px 0 22px">Shortcuts to the areas currently connected to the application.</p>
<div class="cards">
    <a class="card" href="{{ route('foods.index') }}" style="text-decoration:none">Menu items <p>Browse the current restaurant menu.</p></a>
    <a class="card" href="{{ route('admin.offers.index') }}" style="text-decoration:none">Offers <p>Create and manage product promotions.</p></a>
    <a class="card" href="{{ route('admin.orders.index') }}" style="text-decoration:none"><strong>Delivery operations</strong><p>Assign couriers and monitor delivery orders.</p></a>
    <a class="card" href="{{ route('admin.analytics.index') }}" style="text-decoration:none"><strong>Analytics</strong><p>Review revenue, orders, cancellations and best-selling dishes.</p></a>
    <a class="card" href="{{ route('kitchen.index') }}" style="text-decoration:none"><strong>Kitchen display</strong><p>Monitor incoming orders and preparation progress.</p></a>
    <a class="card" href="{{ route('service-desk.index') }}" style="text-decoration:none"><strong>Service desk</strong><p>Serve dine-in orders and record full cash payments.</p></a>
    <a class="card" href="{{ route('admin.tables.index') }}" style="text-decoration:none"><strong>Table management</strong><p>Manage seating, occupancy and active availability.</p></a>
    <a class="card" href="{{ route('reservations.index') }}" style="text-decoration:none"><strong>Reservations</strong><p>Confirm guest bookings and manage time slots.</p></a>
</div>
@endsection
