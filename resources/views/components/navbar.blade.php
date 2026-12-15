<nav>
    <div class="nav-inner">
        <a class="brand" href="{{ route(auth()->check() ? 'courses.index' : 'login') }}">
            <span class="brand-mark" aria-hidden="true">N</span>
            <span>Northstar<span class="brand-subtitle">Institute</span></span>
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
