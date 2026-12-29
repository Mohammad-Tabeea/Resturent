<aside class="sidebar">
    <h3>foodia.</h3>
    @role('admin')
        <a href="{{ route('dashboard') }}">Overview</a>
        <a href="{{ route('foods.index') }}">Menu items</a>
        <a href="{{ route('admin.offers.index') }}">Offers</a>
        <a href="{{ route('admin.orders.index') }}">Delivery orders</a>
        <a href="{{ route('admin.analytics.index') }}">Analytics</a>
        <a href="{{ route('kitchen.index') }}">Kitchen display</a>
        <a href="{{ route('service-desk.index') }}">Service desk</a>
        <a href="{{ route('admin.tables.index') }}">Table management</a>
        <a href="{{ route('reservations.index') }}">Reservations</a>
    @endrole
    @role('manager')
        <a href="{{ route('admin.orders.index') }}">Delivery orders</a>
        <a href="{{ route('kitchen.index') }}">Kitchen display</a>
    @endrole
    @role('chef')
        <a href="{{ route('kitchen.index') }}">Kitchen display</a>
    @endrole
    @role('waiter')
        <a href="{{ route('service-desk.index') }}">Service desk</a>
        <a href="{{ route('reservations.index') }}">Reservations</a>
    @endrole
    @role('cashier')
        <a href="{{ route('service-desk.index') }}">Cash collection</a>
    @endrole
    @role('delivery')
        <a href="{{ route('dashboard') }}">My deliveries</a>
    @endrole
    @role('accountant')
        <span class="sidebar-item sidebar-item-muted">Cash payments · Coming soon</span>
        <span class="sidebar-item sidebar-item-muted">Financial reports · Coming soon</span>
    @endrole
</aside>
