@extends('components.layouts.dashboard')
@section('title', 'Delivery workspace | Foodia')
@section('content')
<h2>Delivery workspace</h2>
<p style="color:var(--role-muted);margin:-12px 0 22px">Your delivery tools will appear here as dispatch and courier workflows are implemented.</p>
<div class="cards">
    <div class="card"><strong>Pending deliveries</strong><p>Assigned delivery tasks will be listed here.</p></div>
    <div class="card"><strong>Completed deliveries</strong><p>Your completed delivery history will be available here.</p></div>
</div>
@endsection