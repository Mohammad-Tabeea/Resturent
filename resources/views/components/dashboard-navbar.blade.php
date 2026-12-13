<nav class="dashboard-navbar">

    <h2>Dashboard</h2>

    <div>

        {{ auth()->user()->name }}
        ({{ auth()->user()->getRoleNames()->first() }})

    </div>

</nav>