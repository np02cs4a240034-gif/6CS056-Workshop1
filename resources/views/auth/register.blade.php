<x-layouts.app title="Register">
    <div class="flex min-h-[calc(100vh-12rem)] items-center justify-center py-4">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="mb-6 text-center">
                <span class="text-xs font-semibold uppercase tracking-wide text-blue-600">Get started</span>
                <h1 class="mt-2 text-2xl font-bold text-gray-900">Create your account</h1>
                <p class="mt-2 text-sm text-gray-500">Start organizing tasks in a focused workspace.</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-1">
                @csrf
                <x-form.input label="Name" name="name" />
                <x-form.input label="Email" name="email" type="email" />
                <x-form.input label="Password" name="password" type="password" />
                <x-form.input label="Confirm Password" name="password_confirmation" type="password" />
                <x-button type="submit" class="mt-3 w-full">Create account</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Log in</a></p>
        </div>
    </div>
</x-layouts.app>
