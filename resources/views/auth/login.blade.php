<x-layouts.app title="Log in">
    <div class="auth-shell">
        <div class="auth-card">
            <div class="auth-heading">
                <span class="auth-eyebrow">Welcome back</span>
                <h1>Log in to Taskflow</h1>
                <p>Sign in to manage and track your work.</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="auth-form">
                @csrf
                <x-form.input label="Email" name="email" type="email" />
                <x-form.input label="Password" name="password" type="password" />

                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>

                <x-button type="submit" class="button-full">Log in</x-button>
            </form>

            <p class="auth-switch">New to Taskflow? <a href="{{ route('register') }}">Create an account</a></p>
        </div>
    </div>
</x-layouts.app>
