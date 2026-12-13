@extends('admin.layouts.admin')

@section('content')

<div class="row">

<div class="col-md-3">
<div class="card shadow p-3">
<h6>Total Users</h6>
<h2>120</h2>
</div>
</div>

<div class="col-md-3">
<div class="card shadow p-3">
<h6>Total Foods</h6>
<h2>45</h2>
</div>
</div>

<div class="col-md-3">
<div class="card shadow p-3">
<h6>Total Orders</h6>
<h2>90</h2>
</div>
</div>

<div class="col-md-3">
<div class="card shadow p-3">
<h6>Revenue</h6>
<h2>$5200</h2>
</div>
</div>

</div>


<div class="row mt-5">

<div class="col-md-6">

<div class="card p-3 shadow">

<h5>Orders Chart</h5>

<canvas id="ordersChart"></canvas>

</div>

</div>


<div class="col-md-6">

<div class="card p-3 shadow">

<h5>Users Growth</h5>

<canvas id="usersChart"></canvas>

</div>

</div>

</div>


<script>

new Chart(document.getElementById('ordersChart'),{

type:'line',

data:{
labels:['Mon','Tue','Wed','Thu','Fri','Sat'],
datasets:[{
label:'Orders',
data:[10,20,15,25,30,40]
}]
}

})


new Chart(document.getElementById('usersChart'),{

type:'bar',

data:{
labels:['Jan','Feb','Mar','Apr','May'],
datasets:[{
label:'Users',
data:[10,25,40,35,60]
}]
}

})

</script>

@endsection