<nav>
    <div class="nav-inner">
        <a class="brand" href="{{ route(auth()->check() ? 'courses.index' : 'login') }}">
            <img class="brand-logo" src="{{ asset('images/bic-logo.png') }}" alt="">
            <span class="brand-copy">
                <span class="brand-name">Biratnagar</span>
                <span class="brand-subtitle">International College</span>
            </span>
        </a>

        <div class="nav-links">
            @auth
                <a href="{{ route('courses.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('courses.*')])>
                    Courses
                </a>
                <a href="{{ route('students.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('students.*')])>
                    Students
                </a>
                <span class="nav-user">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="nav-logout" type="submit">Log out</button>
                </form>
            @endauth

            @guest
                <a class="nav-link" href="{{ route('register') }}">Register</a>
                <a class="nav-link" href="{{ route('login') }}">Log in</a>
            @endguest
        </div>
    </div>
</nav>
