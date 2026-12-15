@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">Learning catalogue</p>
            <h1>Add a course</h1>
            <p class="page-intro">Create a new program for the institute.</p>
        </div>
    </section>

    @if ($errors->any())
        <div class="notice notice--error" role="alert">
            <strong>Please fix the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="panel form-panel">
        <form action="{{ route('courses.store') }}" method="POST" class="form-grid">
            @csrf

            <div class="form-field">
                <label for="name">Course name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div class="form-field">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-field">
                <label for="duration">Duration (hours)</label>
                <input
                    type="number"
                    id="duration"
                    name="duration"
                    value="{{ old('duration') }}"
                    min="1"
                    required
                >
            </div>

            <div class="form-field">
                <label for="fee">Fee (Rs.)</label>
                <input
                    type="number"
                    id="fee"
                    name="fee"
                    value="{{ old('fee') }}"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-field">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty" required>
                    <option value="">Select a level</option>
                    <option value="Easy" {{ old('difficulty') === 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty') === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty') === 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <label class="checkbox-field">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', true) ? 'checked' : '' }}
                >
                Active and visible in the catalogue
            </label>

            <div class="form-actions">
                <button class="button button--primary" type="submit">Create course</button>
                <a class="button button--secondary" href="{{ route('courses.index') }}">Cancel</a>
            </div>
        </form>
    </section>
@endsection