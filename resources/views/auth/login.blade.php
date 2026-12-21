<x-layouts.app title="Log in">
    <div class="mx-auto flex min-h-[calc(100vh-10rem)] max-w-md items-center justify-center py-8">
        <div class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/50 sm:p-8">
            <div class="mb-7 text-center">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-500">Welcome back</span>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950">Log in to Taskflow</h1>
                <p class="mt-2 text-sm text-slate-500">Sign in to manage and track your work.</p>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <x-form.input label="Email" name="email" type="email" />
                <x-form.input label="Password" name="password" type="password" />

                <label class="mb-5 flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-brand-500 focus:ring-brand-500">
                    <span>Remember me</span>
                </label>

                <x-button type="submit" class="w-full">Log in</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">New to Taskflow? <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700">Create an account</a></p>
        </div>
    </div>
</x-layouts.app>
