<aside class="w-full bg-slate-950 px-4 py-4 text-slate-100 md:sticky md:top-0 md:flex md:h-screen md:w-64 md:flex-col md:px-5 md:py-6">
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('tasks.index') }}" class="flex min-w-0 items-center gap-3 rounded-xl px-2 py-2">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-lg font-bold text-white shadow-lg shadow-brand-500/25">T</span>
            <span class="text-lg font-bold tracking-tight text-white">Taskflow</span>
        </a>

        <div class="rounded-xl bg-white p-1.5 shadow-sm md:hidden" title="Biratnagar International College">
            <img src="{{ asset('images/bic-logo.png') }}" alt="Biratnagar International College" class="size-9 object-contain">
        </div>
    </div>

    <div class="mt-5 hidden items-center gap-3 rounded-xl border border-slate-800 bg-slate-900/70 px-3 py-3 md:flex" title="Biratnagar International College">
        <img src="{{ asset('images/bic-logo.png') }}" alt="Biratnagar International College" class="size-11 shrink-0 rounded-lg bg-white p-1 object-contain">
        <div class="min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">College</p>
            <p class="mt-0.5 text-xs font-semibold leading-4 text-slate-100">Biratnagar International College</p>
        </div>
    </div>

    <nav class="mt-3 grid grid-cols-2 gap-2 md:mt-8 md:flex md:flex-col">
        @auth
            <a href="{{ route('tasks.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('tasks.index') ? 'bg-slate-800 text-white' : '' }}">
                <span class="text-base" aria-hidden="true">⌂</span>
                <span>Tasks</span>
            </a>

            <a href="{{ route('tasks.create') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('tasks.create') ? 'bg-slate-800 text-white' : '' }}">
                <span class="text-base" aria-hidden="true">＋</span>
                <span>Create Task</span>
            </a>
        @endauth
    </nav>

    @auth
        <div class="mt-4 border-t border-slate-800 pt-4 md:mt-auto">
            <div class="flex items-center gap-3 rounded-xl px-2 py-2">
                <div class="flex size-9 items-center justify-center rounded-full bg-brand-500 text-sm font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="min-w-0">
                    <strong class="block truncate text-sm text-white">{{ auth()->user()->name }}</strong>
                    <span class="text-xs text-slate-400">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Member' }}</span>
                </div>
            </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-red-500/10 hover:text-red-300">
                <span aria-hidden="true">↪</span>
                <span>Log out</span>
            </button>
        </form>
        </div>
    @else
        <div class="mt-3 grid gap-2 md:mt-auto">
            <a href="{{ route('login') }}" class="rounded-lg border border-slate-700 px-3 py-2.5 text-center text-sm font-semibold text-slate-200 transition hover:border-slate-600 hover:bg-slate-800">
                Log in
            </a>
            <a href="{{ route('register') }}" class="rounded-lg bg-brand-500 px-3 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-brand-600">
                Create account
            </a>
        </div>
    @endauth
</aside>