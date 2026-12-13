<section class="hero">

    <h1>
        Welcome {{ auth()->user()->name }}
    </h1>

    <p>
        {{ ucfirst(auth()->user()->getRoleNames()->first()) }}
        Dashboard
    </p>

</section>