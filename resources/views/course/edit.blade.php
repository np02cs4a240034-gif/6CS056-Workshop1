@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">Learning catalogue</p>
            <h1>Edit course</h1>
            <p class="page-intro">Update the details for {{ $course->name }}.</p>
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
        <form action="{{ route('courses.update', $course) }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label for="name">Course name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $course->name) }}"
                    required
                >
            </div>

            <div class="form-field">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                >{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="form-field">
                <label for="duration">Duration (hours)</label>
                <input
                    type="number"
                    id="duration"
                    name="duration"
                    value="{{ old('duration', $course->duration) }}"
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
                    value="{{ old('fee', $course->fee) }}"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="form-field">
                <label for="difficulty">Difficulty</label>
                <select id="difficulty" name="difficulty" required>
                    <option value="Easy" {{ old('difficulty', $course->difficulty) === 'Easy' ? 'selected' : '' }}>Easy</option>
                    <option value="Medium" {{ old('difficulty', $course->difficulty) === 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Hard" {{ old('difficulty', $course->difficulty) === 'Hard' ? 'selected' : '' }}>Hard</option>
                </select>
            </div>

            <label class="checkbox-field">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                >
                Active and visible in the catalogue
            </label>

            <div class="form-actions">
                <button class="button button--primary" type="submit">Save changes</button>
                <a class="button button--secondary" href="{{ route('courses.index') }}">Cancel</a>
            </div>
        </form>
    </section>
@endsection
