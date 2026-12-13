@extends('admin.layouts.admin')

@section('content')

    <h4>edit Food</h4>

    <form action="{{route('updateFood', $food->id)}}" method="POST">
        @method('PUT')
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $food->name }}">
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" class="form-control" value="{{ $food->price }}">
        </div>
        <div class="mb-3">
            <label>Category</label>

            <select name="category_id" class="form-control" required>
                <option value="" disabled {{ !$food->category_id ? 'selected' : '' }}>Choose Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $food->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

        </div>

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">

                <option value="active">Active</option>
                <option value="inactive">Inactive</option>

            </select>

        </div>

        <button class="btn btn-success">
            Save
        </button>

    </form>

@endsection