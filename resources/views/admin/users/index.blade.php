@extends('admin.layout.admin')

@section('content')

<h4>Users</h4>

<table class="table shadow">

<thead>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<tr>

<td>1</td>
<td>Mohammad</td>
<td>test@mail.com</td>
<td>Admin</td>

<td>

<button class="btn btn-sm btn-warning">Edit</button>

<button class="btn btn-sm btn-danger">Delete</button>

</td>

</tr>

</tbody>

</table>

@endsection