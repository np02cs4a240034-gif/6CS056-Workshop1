@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h1>Register</h1>

    @include('partials.errors')

    <form class="panel form-panel form-grid" action="{{ route('register') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>

        <div class="form-field">
            <label for="password_confirmation">Password confirmation</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <button class="button button--primary" type="submit">Create account</button>
    </form>
@endsection
