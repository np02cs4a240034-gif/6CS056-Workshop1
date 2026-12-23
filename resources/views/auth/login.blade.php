<x-layouts.app title="Log in">
    <div class="flex min-h-[calc(100vh-12rem)] items-center justify-center">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="mb-6 text-center">
                <span class="text-xs font-semibold uppercase tracking-wide text-blue-600">Welcome back</span>
                <h1 class="mt-2 text-2xl font-bold text-gray-900">Log in to Taskflow</h1>
                <p class="mt-2 text-sm text-gray-500">Sign in to manage and track your work.</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-1">
                @csrf
                <x-form.input label="Email" name="email" type="email" />
                <x-form.input label="Password" name="password" type="password" />

                <label class="flex items-center gap-2 py-2 text-sm text-gray-700">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span>Remember me</span>
                </label>

                <x-button type="submit" class="mt-3 w-full">Log in</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">New to Taskflow? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Create an account</a></p>
        </div>
    </div>
</x-layouts.app>
