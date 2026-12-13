<nav class="navbar">
    <a href="{{ route('home') }}" class="logo">
        Food<span>World</span>
    </a>

    <ul id="navLinks" class="nav-links">
        <li>
            <a href="{{ route('home') }}" class="active">
                Home
            </a>
        </li>

        <li>
            <a href="{{ route('cart.index') }}">
                🛒 Cart
            </a>
        </li>

        <li>
            <a href="{{ route('menu.index') }}">
                Menu
            </a>
        </li>

        @auth
            @if(
                    auth()->user()->hasRole('admin') ||
                    auth()->user()->hasRole('chef') ||
                    auth()->user()->hasRole('delivery') ||
                    auth()->user()->hasRole('accountant')

                )
                <li>
                    <a href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>
            @endif
        @endauth

        <li>
            <a href="#">
                Gallery
            </a>
        </li>

        <li>
            <a href="#">
                About
            </a>
        </li>
    </ul>

    <div class="nav-actions">

        @guest
            <a href="{{ route('loginPage') }}" class="btn btn-outline">
                Login
            </a>

            <a href="{{ route('registerPage') }}" class="btn">
                Register
            </a>
        @endguest

        @auth
            <div class="user-menu">

                <span class="user-name">
                    👤 {{ auth()->user()->name }}
                    ({{ ucfirst(auth()->user()->getRoleNames()->first()) }})
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-logout">
                        Logout
                    </button>
                </form>

            </div>
        @endauth

    </div>

    <div class="menu-icon" onclick="toggleMenu()">
        ☰
    </div>
</nav>