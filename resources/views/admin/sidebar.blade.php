<aside class="admin-sidebar">
    <a class="admin-brand" href="{{ route('dashboard') }}">foodia<span>.</span></a>
    <div class="admin-nav-label">Workspace</div>
    <nav class="admin-nav" aria-label="Administration">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fa fa-grid-2"></i> Overview</a>
        <a href="/admin/users"><i class="fa fa-users"></i> Users</a>
        <a href="{{ route('show_foods') }}"><i class="fa fa-utensils"></i> Menu items</a>
        <a href="{{ route('admin.offers.index') }}" class="{{ request()->routeIs('admin.offers.*') ? 'active' : '' }}"><i class="fa fa-tags"></i> Offers</a>
        <a href="{{ route('show_orders') }}"><i class="fa fa-receipt"></i> Orders</a>
        <a href="{{ route('show_analytics') }}"><i class="fa fa-chart-line"></i> Analytics</a>
    </nav>
    <div class="admin-sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="fa fa-arrow-right-from-bracket me-2"></i> Sign out</button>
        </form>
    </div>
</aside>