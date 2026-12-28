@extends('admin.layouts.admin')
@section('title', 'Add menu item | Foodia')
@section('section-name', 'Add menu item')
@section('content')
<header class="admin-page-heading"><div><h1>Add a menu item</h1><p>Introduce a new dish to your menu.</p></div><a href="{{ route('show_foods') }}" class="btn btn-outline-secondary">Back to menu</a></header>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<section class="card"><div class="card-body">
    <form action="{{ route('foods.store') }}" method="POST" class="row g-3" style="max-width:850px">
        @csrf
        <div class="col-md-8"><label class="form-label" for="name">Dish name</label><input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
        <div class="col-md-4"><label class="form-label" for="price">Base price</label><input id="price" type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price') }}" required></div>
        <div class="col-md-8"><label class="form-label" for="category_id">Category</label><select id="category_id" name="category_id" class="form-select"><option value="">Choose category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label" for="status">Availability</label><select id="status" name="status" class="form-select"><option value="active">Available</option><option value="inactive">Unavailable</option></select></div>
        <div class="col-12 pt-2"><button type="submit" class="btn btn-primary">Save menu item</button></div>
    </form>
</div></section>
@endsection