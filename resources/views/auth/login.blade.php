@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    @include('partials.errors')

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
@endsection
