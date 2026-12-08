<aside class="sidebar">
    <a href="{{ route('tasks.index') }}" class="brand">
        <span class="brand-mark">T</span>
        <span class="brand-name">Taskflow</span>
    </a>

    <nav class="sidebar-nav">
        @auth
            <a href="{{ route('tasks.index') }}"
                class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">⌂</span>
                <span>My Tasks</span>
            </a>

            <a href="{{ route('tasks.create') }}"
                class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">＋</span>
                <span>Create Task</span>
            </a>
        @endauth
    </nav>

    @auth
        <div class="account-card">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="account-details">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="nav-link logout-link">
                <span class="nav-icon" aria-hidden="true">↪</span>
                <span>Log out</span>
            </button>
        </form>
    @else
        <div class="sidebar-auth">
            <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                Log in
            </a>
            <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}">
                Create account
            </a>
        </div>
    @endauth
</aside>