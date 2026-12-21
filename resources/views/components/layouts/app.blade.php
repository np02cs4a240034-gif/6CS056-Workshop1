<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Task Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="min-h-screen md:flex">

        <x-navigation />

        <div class="min-w-0 flex-1">
            <header class="flex min-h-20 items-center justify-between border-b border-slate-200 bg-white px-5 py-4 sm:px-7 lg:px-8">
                <div class="flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-brand-500 text-sm font-bold text-white shadow-sm">T</span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Workspace</p>
                        <strong class="text-sm text-slate-800 sm:text-base">Task Management</strong>
                    </div>
                </div>
                @auth
                    @if(auth()->user()->isAdmin())
                        <span class="rounded-full border border-violet-200 bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">Administrator</span>
                    @else
                        <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">Member</span>
                    @endif
                @endauth
            </header>

            <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
                {{ $slot }}
            </main>

        </div>

    </div>

</body>

</html>