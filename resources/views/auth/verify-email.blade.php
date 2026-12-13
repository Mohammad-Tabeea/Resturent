<form method="POST" action="{{ route('verifyOtp') }}">
    @csrf

    <input type="hidden" name="email" value="{{ session('email') }}">

    <input type="text" name="otp" placeholder="Enter OTP">

    <button type="submit">Verify</button>
</form>