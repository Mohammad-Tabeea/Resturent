@extends('admin.layout.admin')

@section('content')

<h4>Order #{{$order->id}}</h4>

<p>User : {{$order->user->name}}</p>

<p>Total : {{$order->total}} $</p>

<table class="table">

<thead>

<tr>

<th>Food</th>
<th>Quantity</th>
<th>Price</th>

</tr>

</thead>

<tbody>

@foreach($order->items as $item)

<tr>

<td>{{$item->food->name}}</td>
<td>{{$item->quantity}}</td>
<td>{{$item->price}}</td>

</tr>

@endforeach

</tbody>

</table>

@endsection