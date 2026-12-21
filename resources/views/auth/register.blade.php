<x-layouts.app title="Register">
    <div class="mx-auto flex min-h-[calc(100vh-10rem)] max-w-md items-center justify-center py-8">
        <div class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/50 sm:p-8">
            <div class="mb-7 text-center">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-500">Get started</span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950">Create your account</h1>
                <p class="mt-2 text-sm text-slate-500">Start organizing tasks in a focused workspace.</p>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <x-form.input label="Name" name="name" />
                <x-form.input label="Email" name="email" type="email" />
                <x-form.input label="Password" name="password" type="password" />
                <x-form.input label="Confirm Password" name="password_confirmation" type="password" />
                <x-button type="submit" class="w-full">Create account</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Log in</a></p>
        </div>
    </div>
</x-layouts.app>
