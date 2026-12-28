@extends('admin.layouts.admin')
@section('title', 'Overview | Foodia')
@section('section-name', 'Overview')
@section('content')
<header class="admin-page-heading"><div><h1>Overview</h1><p>Your restaurant workspace at a glance.</p></div></header>
<div class="row g-3">
    <div class="col-md-6 col-xl-4"><a href="{{ route('foods.index') }}" class="card h-100 text-decoration-none"><div class="card-body"><div class="kpi-label">Menu management</div><div class="kpi-value"><i class="fa fa-utensils" style="font-size:23px;color:#a94f32"></i></div><div class="kpi-note">Browse and maintain menu items</div></div></a></div>
    <div class="col-md-6 col-xl-4"><a href="{{ route('admin.offers.index') }}" class="card h-100 text-decoration-none"><div class="card-body"><div class="kpi-label">Promotions</div><div class="kpi-value"><i class="fa fa-tags" style="font-size:23px;color:#a94f32"></i></div><div class="kpi-note">Create and manage product offers</div></div></a></div>
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body"><div class="kpi-label">Order operations</div><div class="kpi-value"><i class="fa fa-receipt" style="font-size:23px;color:#a94f32"></i></div><div class="kpi-note">The order administration screens are not connected yet</div></div></div></div>
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body"><div class="kpi-label">Analytics</div><div class="kpi-value"><i class="fa fa-chart-line" style="font-size:23px;color:#a94f32"></i></div><div class="kpi-note">Live reporting is not connected yet</div></div></div></div>
</div>
@endsection