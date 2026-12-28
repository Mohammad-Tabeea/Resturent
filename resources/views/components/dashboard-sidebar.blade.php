<aside class="sidebar">
    <h3>foodia.</h3>
    @role('admin')
        <a href="{{ route('dashboard') }}">Overview</a>
        <a href="{{ route('foods.index') }}">Menu items</a>
        <a href="{{ route('admin.offers.index') }}">Offers</a>
        <span class="sidebar-item sidebar-item-muted">Orders · Not connected</span>
        <span class="sidebar-item sidebar-item-muted">Analytics · Not connected</span>
    @endrole
    @role('chef')
        <span class="sidebar-item">Menu overview</span>
        <span class="sidebar-item sidebar-item-muted">Kitchen queue · Coming soon</span>
    @endrole
    @role('delivery')
        <span class="sidebar-item sidebar-item-muted">Assigned deliveries · Coming soon</span>
        <span class="sidebar-item sidebar-item-muted">Delivery history · Coming soon</span>
    @endrole
    @role('accountant')
        <span class="sidebar-item sidebar-item-muted">Cash payments · Coming soon</span>
        <span class="sidebar-item sidebar-item-muted">Financial reports · Coming soon</span>
    @endrole
</aside>