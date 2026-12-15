@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    @include('partials.errors')

    <form class="panel form-panel form-grid" action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>

        <button class="button button--primary" type="submit">Log in</button>
    </form>
@endsection
