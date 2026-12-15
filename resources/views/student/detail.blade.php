@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

    <section class="page-heading">
        <div>
            <p class="eyebrow">Community directory</p>
            <h1>{{ $student->name }}</h1>
            <p class="page-intro">Student profile and contact details.</p>
        </div>
        <a class="button button--primary" href="{{ route('students.edit', $student) }}">Edit student</a>
    </section>

    <section class="panel detail-panel">
        <dl class="detail-grid">
            <div>
                <dt>Email</dt>
                <dd>{{ $student->email }}</dd>
            </div>
            <div>
                <dt>Phone</dt>
                <dd>{{ $student->phone }}</dd>
            </div>
            <div>
                <dt>Address</dt>
                <dd>{{ $student->address ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt>Date of birth</dt>
                <dd>{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</dd>
            </div>
            <div>
                <dt>Age</dt>
                <dd>{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>
        <a class="text-link" href="{{ route('students.index') }}">Back to students</a>
    </section>

@endsection