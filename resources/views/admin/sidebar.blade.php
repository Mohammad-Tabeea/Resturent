<style>

.sidebar{
width:260px;
height:100vh;
background:#111827;
position:fixed;
padding:20px;
color:white;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin-bottom:10px;
border-radius:10px;
}

.sidebar a:hover{
background:#374151;
}

</style>

<div class="sidebar">

<h3>🍔 Foodia</h3>

<a href="/admin/dashboard">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="/admin/users">
<i class="fa fa-users"></i> Users
</a>

<a href="{{route('show_foods')}}">
<i class="fa fa-utensils"></i> Foods
</a>

<a href="{{ route('admin.offers.index') }}">
<i class="fa fa-tags"></i> Offers
</a>

<a href="{{route('show_orders')}}">
<i class="fa fa-list"></i> Orders
</a>

<a href="{{route('show_analytics')}}">
<i class="fa fa-chart-line"></i> Analytics
</a>

<form action="{{route('logout')}}" method="POST">
@csrf
<button class="btn btn-danger w-100 mt-3">Logout</button>
</form>

</div>