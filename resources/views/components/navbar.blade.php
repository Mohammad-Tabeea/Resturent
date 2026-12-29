<nav class="navbar">
    <a href="{{ route('home') }}" class="logo" aria-label="Foodia home">foodia<span>.</span></a>
    <ul id="navLinks" class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*', 'food.show') ? 'active' : '' }}">Menu</a></li>
        @auth
            <li><a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">Basket</a></li>
            @if(auth()->user()->hasAnyRole(['admin', 'manager', 'chef', 'delivery', 'accountant', 'waiter', 'cashier']))
                <li><a href="{{ route('dashboard') }}">Workspace</a></li>
            @endif
        @endauth
    </ul>
    <div class="nav-actions">
        @guest
            <a href="{{ route('loginPage') }}" class="btn btn-outline">Sign in</a>
            <a href="{{ route('registerPage') }}" class="btn">Create account</a>
        @else
            <div class="user-menu">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-logout">Sign out</button>
                </form>
            </div>
        @endguest
    </div>
    <button type="button" class="menu-icon" onclick="toggleMenu()" aria-label="Toggle navigation" aria-controls="navLinks">☰</button>
</nav>