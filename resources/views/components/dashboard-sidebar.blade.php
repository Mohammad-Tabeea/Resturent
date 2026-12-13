<aside class="sidebar">

    <h3>Food World</h3>

    @role('admin')

    <a href="#">Users</a>
    <a href="#">Orders</a>
    <a href="#">Statistics</a>

    @endrole

    @role('chef')

    <a href="#">Meals</a>
    <a href="#">Categories</a>
    <a href="#">Kitchen Orders</a>

    @endrole

    @role('delivery')

    <a href="#">Pending Orders</a>
    <a href="#">Delivered Orders</a>

    @endrole


    @role('accountant')
    <a href="#">Invoices</a>
    <a href="#">Payments</a>
    <a href="#">Reports</a>
    @endrole

</aside>