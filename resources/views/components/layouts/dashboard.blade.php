<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <x-dashboard-navbar />

    <div class="dashboard-container">

        <x-dashboard-sidebar />

        <main class="dashboard-content">

            <x-dashboard-hero />

            @yield('content')

        </main>

    </div>

    <x-dashboard-footer />

</body>
</html>