<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Task Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 font-sans text-gray-900">

    <div class="flex min-h-screen flex-col md:flex-row">

        <x-navigation />

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between border-b border-gray-200 bg-white px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex flex-col">
                    <span class="text-xs font-medium uppercase tracking-wide text-gray-500">Workspace</span>
                    <strong class="text-sm text-gray-900 sm:text-base">Task Management</strong>
                </div>
                @auth
                    @if(auth()->user()->isAdmin())
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Administrator</span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">Member</span>
                    @endif
                @endauth
            </header>

            <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

                {{ $slot }}

            </main>

            <x-footer />
        </div>

    </div>

</body>

</html>