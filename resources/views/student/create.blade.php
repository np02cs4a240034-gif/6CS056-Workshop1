@extends('layouts.app')

@section('title', 'Create Student')

@section('content')

    <section class="page-heading">
        <div>
            <p class="eyebrow">Community directory</p>
            <h1>Add a student</h1>
            <p class="page-intro">Welcome a new learner to the institute.</p>
        </div>
    </section>

    @include('partials.errors')

    <section class="panel form-panel">
        <form action="{{ route('students.store') }}" method="POST" class="form-grid">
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
                <label for="phone">Phone</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required>
            </div>

            <div class="form-field">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3">{{ old('address') }}</textarea>
            </div>

            <div class="form-field">
                <label for="date_of_birth">Date of birth</label>
                <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
            </div>

            <div class="form-actions">
                <button class="button button--primary" type="submit">Create student</button>
                <a class="button button--secondary" href="{{ route('students.index') }}">Cancel</a>
            </div>
        </form>
    </section>

@endsection