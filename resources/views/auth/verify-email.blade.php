<x-layouts.app>
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-brand">foodia<span>.</span></div>
        <h1>Verify your email</h1>
        <p>Enter the verification code sent to your email address.</p>
        @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('verifyOtp') }}">
            @csrf
            <input type="hidden" name="email" value="{{ session('email') }}">
            <label for="otp">Verification code</label>
            <input id="otp" type="text" name="otp" placeholder="Enter your code" inputmode="numeric" autocomplete="one-time-code" required>
            <button type="submit">Verify email</button>
        </form>
    </section>
</main>
</x-layouts.app>