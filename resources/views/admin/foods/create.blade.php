@extends('admin.layouts.admin')

@section('content')

    <h4>Add Food</h4>

    <form action="{{route('addFood')}}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" class="form-control">
        </div>
        <div class="mb-3">
            <label>Category</label>

            <select name="category_id" class="form-control">

                <option value="">Choose Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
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