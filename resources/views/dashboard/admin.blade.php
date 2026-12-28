@extends('components.layouts.dashboard')
@section('title', 'Administration | Foodia')
@section('content')
<h2>Administration</h2>
<p style="color:var(--role-muted);margin:-12px 0 22px">Shortcuts to the main restaurant management areas.</p>
<div class="cards">
    <a class="card" href="{{ route('show_orders') }}" style="text-decoration:none">Orders <p>Review customer orders.</p></a>
    <a class="card" href="{{ route('show_foods') }}" style="text-decoration:none">Menu <p>Manage dishes and availability.</p></a>
    <a class="card" href="{{ route('admin.offers.index') }}" style="text-decoration:none">Offers <p>Manage active and upcoming promotions.</p></a>
    <a class="card" href="{{ route('show_analytics') }}" style="text-decoration:none">Analytics <p>Open restaurant reporting.</p></a>
</div>
@endsection