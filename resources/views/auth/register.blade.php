<x-layouts.app title="Register">
    <div class="auth-shell">
        <div class="auth-card">
            <div class="auth-heading">
                <span class="auth-eyebrow">Get started</span>
                <h1>Create your account</h1>
                <p>Start organizing tasks in a focused workspace.</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="auth-form">
                @csrf
                <x-form.input label="Name" name="name" />
                <x-form.input label="Email" name="email" type="email" />
                <x-form.input label="Password" name="password" type="password" />
                <x-form.input label="Confirm Password" name="password_confirmation" type="password" />
                <x-button type="submit" class="button-full">Create account</x-button>
            </form>

            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
        </div>
    </div>
</x-layouts.app>
