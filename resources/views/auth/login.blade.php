<x-layouts.app>
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-brand">foodia<span>.</span></div>
        <h1>Welcome back</h1>
        <p>Sign in to continue to your account.</p>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Your password" autocomplete="current-password" required>
            <button type="submit">Sign in</button>
        </form>
        <p class="auth-foot">New to Foodia? <a href="{{ route('registerPage') }}">Create an account</a></p>
    </section>
</main>
</x-layouts.app>