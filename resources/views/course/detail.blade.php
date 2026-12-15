@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">Course overview</p>
            <h1>{{ $course->name }}</h1>
            <p class="page-intro">{{ $course->description }}</p>
        </div>
        <a class="button button--primary" href="{{ route('courses.edit', $course) }}">Edit course</a>
    </section>

    <section class="panel detail-panel">
        <dl class="detail-grid">
            <div>
                <dt>Duration</dt>
                <dd>{{ $course->duration }} hours</dd>
            </div>
            <div>
                <dt>Fee</dt>
                <dd>Rs. {{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div>
                <dt>Difficulty</dt>
                <dd>{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt>Status</dt>
                <dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div>
                <dt>Created</dt>
                <dd>{{ $course->created_at->format('d M Y') }}</dd>
            </div>
            <div>
                <dt>Last updated</dt>
                <dd>{{ $course->updated_at->format('d M Y') }}</dd>
            </div>
        </dl>
        <a class="text-link" href="{{ route('courses.index') }}">Back to courses</a>
    </section>
@endsection
