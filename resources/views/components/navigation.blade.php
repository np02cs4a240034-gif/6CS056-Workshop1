<aside class="w-full shrink-0 bg-gray-900 px-4 py-4 text-white md:min-h-screen md:w-60 md:px-5 md:py-7">
    <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 rounded-md px-2 py-1 text-lg font-bold">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-sm">T</span>
        <span>Taskflow</span>
    </a>

    <nav class="mt-4 flex flex-col gap-1 md:mt-8">
        @auth
            <a href="{{ route('tasks.index') }}"
                class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm {{ request()->routeIs('tasks.index') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <span aria-hidden="true">⌂</span>
                <span>My Tasks</span>
            </a>

            <a href="{{ route('tasks.create') }}"
                class="flex items-center gap-3 rounded-md px-3 py-2.5 text-sm {{ request()->routeIs('tasks.create') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                <span aria-hidden="true">＋</span>
                <span>Create Task</span>
            </a>
        @endauth
    </nav>

    @auth
        <div class="mt-5 flex items-center gap-3 border-t border-gray-700 pt-4 md:mt-8">
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gray-700 text-sm font-semibold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="min-w-0">
                <strong class="block truncate text-sm">{{ auth()->user()->name }}</strong>
                <span class="text-xs text-gray-400">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="flex w-full cursor-pointer items-center gap-3 rounded-md px-3 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white">
                <span aria-hidden="true">↪</span>
                <span>Log out</span>
            </button>
        </form>
    @else
        <div class="mt-4 flex flex-col gap-1 md:mt-8">
            <a href="{{ route('login') }}" class="rounded-md px-3 py-2.5 text-sm {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Log in
            </a>
            <a href="{{ route('register') }}" class="rounded-md px-3 py-2.5 text-sm {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Create account
            </a>
        </div>
    @endauth
</aside>