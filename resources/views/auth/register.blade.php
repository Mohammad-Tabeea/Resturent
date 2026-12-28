<x-layouts.app>
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-brand">foodia<span>.</span></div>
        <h1>Create your account</h1>
        <p>A few details and you're ready to order.</p>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Full name</label>
            <input id="name" type="text" name="name" placeholder="Your name" value="{{ old('name') }}" autocomplete="name" required>
            <label for="phone">Phone number</label>
            <input id="phone" type="tel" name="phone" placeholder="Your phone number" value="{{ old('phone') }}" autocomplete="tel">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" autocomplete="email" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Create a password" autocomplete="new-password" required>
            <button type="submit">Create account</button>
        </form>
        <p class="auth-foot">Already have an account? <a href="{{ route('loginPage') }}">Sign in</a></p>
    </section>
</main>
</x-layouts.app>