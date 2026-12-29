<aside class="sidebar">
    <h3>foodia.</h3>
    @role('admin')
        <a href="{{ route('dashboard') }}">Overview</a>
        <a href="{{ route('foods.index') }}">Menu items</a>
        <a href="{{ route('admin.offers.index') }}">Offers</a>
        <a href="{{ route('admin.orders.index') }}">Delivery orders</a>
        <span class="sidebar-item sidebar-item-muted">Analytics · Not connected</span>
    @endrole
    @role('manager')
        <a href="{{ route('admin.orders.index') }}">Delivery orders</a>
    @endrole
    @role('chef')
        <span class="sidebar-item">Menu overview</span>
        <span class="sidebar-item sidebar-item-muted">Kitchen queue · Coming soon</span>
    @endrole
    @role('delivery')
        <a href="{{ route('dashboard') }}">My deliveries</a>
    @endrole
    @role('accountant')
        <span class="sidebar-item sidebar-item-muted">Cash payments · Coming soon</span>
        <span class="sidebar-item sidebar-item-muted">Financial reports · Coming soon</span>
    @endrole
</aside>
