<aside class="admin-sidebar">
    <a class="admin-brand" href="{{ route('dashboard') }}">foodia<span>.</span></a>
    <div class="admin-nav-label">Workspace</div>
    <nav class="admin-nav" aria-label="Administration">
        <a href="{{ route('dashboard') }}"><i class="fa fa-grid-2"></i> Overview</a>
        @role('admin')
            <a href="{{ route('foods.index') }}"><i class="fa fa-utensils"></i> Menu items</a>
            <a href="{{ route('admin.offers.index') }}" class="{{ request()->routeIs('admin.offers.*') ? 'active' : '' }}"><i class="fa fa-tags"></i> Offers</a>
        @endrole
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fa fa-truck"></i> Delivery orders</a>
        <a href="{{ route('kitchen.index') }}" class="{{ request()->routeIs('kitchen.*') ? 'active' : '' }}"><i class="fa fa-display"></i> Kitchen display</a>
        <a href="{{ route('service-desk.index') }}" class="{{ request()->routeIs('service-desk.*') ? 'active' : '' }}"><i class="fa fa-cash-register"></i> Service desk</a>
        <a href="{{ route('admin.tables.index') }}" class="{{ request()->routeIs('admin.tables.*') ? 'active' : '' }}"><i class="fa fa-chair"></i> Tables</a>
        <a href="{{ route('reservations.index') }}" class="{{ request()->routeIs('reservations.*') ? 'active' : '' }}"><i class="fa fa-calendar-check"></i> Reservations</a>
    </nav>
    <div class="admin-nav-label mt-4">More tools</div>
    <div class="admin-nav">
        <a href="{{ route('admin.analytics.index') }}" class="{{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}"><i class="fa fa-chart-line"></i> Analytics</a>
    </div>
    <div class="admin-sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><i class="fa fa-arrow-right-from-bracket me-2"></i> Sign out</button></form>
    </div>
</aside>
