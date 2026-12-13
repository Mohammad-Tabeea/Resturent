@extends('admin.layouts.admin')

@section('content')

    <div class="d-flex justify-content-between mb-4">

        <h4>Foods</h4>

        <a href="{{ route('create_food') }}" class="btn btn-primary">
            Add Food
        </a>

    </div>

    <table class="table table-striped shadow">

        <thead>

            <tr>

                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Status</th>
                <th>Actions</th>

            </tr>

        </thead>

        <tbody>

            @foreach($foods as $food)

                <tr>

                    <td>{{$food->id}}</td>

                    <td>{{$food->name}}</td>

                    <td>{{$food->price}} $</td>

                    <td>{{$food->category->name ?? 'none'}}</td>

                    <td>{{$food->status}}</td>

                    <td>

                        <a href="{{ route('edit_food', $food->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{route('deleteFood', $food->id)}}" method="POST" style="display:inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

@endsection