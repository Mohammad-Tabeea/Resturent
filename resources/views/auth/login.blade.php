<form method="POST" action="{{ url('/login') }}"> 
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


    <input 
        type="email" 
        name="email" 
        placeholder="Email"
        value="{{ old('email') }}"
        required
    >

    <input 
        type="password" 
        name="password" 
        placeholder="Password"
        required
    >

    <button type="submit">
        Login
    </button>
</form>