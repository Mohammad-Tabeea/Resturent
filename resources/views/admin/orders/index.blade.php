@extends('admin.layout.admin')

@section('content')

<h4>Orders</h4>

<table class="table table-bordered shadow">

<thead>

<tr>

<th>ID</th>
<th>User</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@foreach($orders as $order)

<tr>

<td>{{$order->id}}</td>

<td>{{$order->user->name}}</td>

<td>{{$order->total}} $</td>

<td>{{$order->status}}</td>

<td>{{$order->created_at}}</td>

<td>

<a href="/admin/orders/{{$order->id}}"
class="btn btn-sm btn-info">

View

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection