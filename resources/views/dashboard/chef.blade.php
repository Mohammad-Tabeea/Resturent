@extends('components.layouts.dashboard')
@section('title', 'Kitchen workspace | Foodia')
@section('content')
<h2>Kitchen workspace</h2>
<p style="color:var(--role-muted);margin:-12px 0 22px">Your tools for preparing and coordinating dishes.</p>
<div class="cards">
    <div class="card"><strong>Menu items</strong><p>Review the dishes currently offered by the restaurant.</p></div>
    <div class="card"><strong>Categories</strong><p>Browse the menu structure and its food categories.</p></div>
    <div class="card"><strong>Kitchen orders</strong><p>The live kitchen queue will be available when the kitchen display module is connected.</p></div>
</div>
@endsection