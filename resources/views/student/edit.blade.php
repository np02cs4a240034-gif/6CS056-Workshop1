@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

    <section class="page-heading">
        <div>
            <p class="eyebrow">Community directory</p>
            <h1>Edit student</h1>
            <p class="page-intro">Update the details for {{ $student->name }}.</p>
        </div>
    </section>

    @include('partials.errors')

    <section class="panel form-panel">
        <form action="{{ route('students.update', $student) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required>
            </div>

            <div class="form-field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required>
            </div>

            <div class="form-field">
                <label for="phone">Phone</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $student->phone) }}" required>
            </div>

            <div class="form-field">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3">{{ old('address', $student->address) }}</textarea>
            </div>

            <div class="form-field">
                <label for="date_of_birth">Date of birth</label>
                <input
                    id="date_of_birth"
                    type="date"
                    name="date_of_birth"
                    value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                >
            </div>

            <div class="form-actions">
                <button class="button button--primary" type="submit">Save changes</button>
                <a class="button button--secondary" href="{{ route('students.index') }}">Cancel</a>
            </div>
        </form>
    </section>

@endsection