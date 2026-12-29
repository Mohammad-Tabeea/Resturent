@extends('components.layouts.dashboard')
@section('title', 'Kitchen workspace | Foodia')
@section('content')
<h2>Kitchen workspace</h2>
<p style="color:var(--role-muted);margin:-12px 0 22px">Open the live kitchen queue to start preparation and mark orders ready.</p>
<div class="cards">
    <a class="card" href="{{ route('kitchen.index') }}" style="text-decoration:none"><strong>Open kitchen display</strong><p>Manage new orders, preparation and ready-to-serve tickets.</p></a>
</div>
@endsection