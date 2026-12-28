<nav class="dashboard-navbar">
    <h2>foodia<span>.</span></h2>
    <div class="dashboard-user">
        <span>{{ auth()->user()->name }}</span>
        <span class="dashboard-role">{{ ucfirst(auth()->user()->getRoleNames()->first() ?? 'Team member') }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sign out</button></form>
    </div>
</nav>