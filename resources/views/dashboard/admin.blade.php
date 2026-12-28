@extends('components.layouts.dashboard')
@section('title', 'Administration | Foodia')
@section('content')
<h2>Administration</h2>
<p style="color:var(--role-muted);margin:-12px 0 22px">Shortcuts to the areas currently connected to the application.</p>
<div class="cards">
    <a class="card" href="{{ route('foods.index') }}" style="text-decoration:none">Menu items <p>Browse the current restaurant menu.</p></a>
    <a class="card" href="{{ route('admin.offers.index') }}" style="text-decoration:none">Offers <p>Create and manage product promotions.</p></a>
    <div class="card"><strong>Order operations</strong><p>Order administration is not connected to this workspace yet.</p></div>
    <div class="card"><strong>Analytics</strong><p>Reporting will be available when verified analytics data is connected.</p></div>
</div>
@endsection