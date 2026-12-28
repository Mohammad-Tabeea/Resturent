<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Foodia | Team workspace')</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/role-dashboard.css') }}">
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