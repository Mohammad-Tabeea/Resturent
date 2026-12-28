<aside class="admin-sidebar">
    <a class="admin-brand" href="{{ route('dashboard') }}">foodia<span>.</span></a>
    <div class="admin-nav-label">Workspace</div>
    <nav class="admin-nav" aria-label="Administration">
        <a href="{{ route('dashboard') }}"><i class="fa fa-grid-2"></i> Overview</a>
        <a href="{{ route('foods.index') }}"><i class="fa fa-utensils"></i> Menu items</a>
        <a href="{{ route('admin.offers.index') }}" class="{{ request()->routeIs('admin.offers.*') ? 'active' : '' }}"><i class="fa fa-tags"></i> Offers</a>
    </nav>
    <div class="admin-nav-label mt-4">More tools</div>
    <div class="admin-nav">
        <span class="admin-nav-disabled"><i class="fa fa-users"></i> User management <small>Not connected</small></span>
        <span class="admin-nav-disabled"><i class="fa fa-receipt"></i> Order operations <small>Not connected</small></span>
        <span class="admin-nav-disabled"><i class="fa fa-chart-line"></i> Analytics <small>Not connected</small></span>
    </div>
    <div class="admin-sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><i class="fa fa-arrow-right-from-bracket me-2"></i> Sign out</button></form>
    </div>
</aside>