@extends('admin.layout.admin')

@section('content')

<h4>Analytics</h4>

<div class="row">

<div class="col-md-6">

<div class="card p-3 shadow">

<h5>Orders Per Month</h5>

<canvas id="ordersChart"></canvas>

</div>

</div>

<div class="col-md-6">

<div class="card p-3 shadow">

<h5>Revenue</h5>

<canvas id="revenueChart"></canvas>

</div>

</div>

</div>

<script>

new Chart(document.getElementById('ordersChart'),{

type:'bar',

data:{
labels:['Jan','Feb','Mar','Apr','May'],
datasets:[{
label:'Orders',
data:[30,50,20,70,90]
}]
}

})


new Chart(document.getElementById('revenueChart'),{

type:'line',

data:{
labels:['Jan','Feb','Mar','Apr','May'],
datasets:[{
label:'Revenue',
data:[1000,2000,1500,4000,5000]
}]
}

})

</script>

@endsection