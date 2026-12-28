<header class="admin-topbar">
    <div class="admin-topbar-title">Restaurant management / <strong>@yield('section-name', 'Overview')</strong></div>
    <div class="admin-user">
        <span>{{ Auth::user()->name }}</span>
        <span class="admin-avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
    </div>
</header>