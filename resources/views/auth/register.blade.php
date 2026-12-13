<form method="POST" action="{{ route('register') }}">
    @csrf

    {{-- Errors --}}
    @if ($errors->any())
        <div style="color:red; margin-bottom:15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
    <input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}">
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">
        Register
    </button>
</form>