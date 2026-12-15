@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">Learning catalogue</p>
            <h1>Courses</h1>
            <p class="page-intro">Explore the programs and keep your learning on track.</p>
        </div>
        <a class="button button--primary" href="{{ route('courses.create') }}">
            <span aria-hidden="true">+</span> Add a course
        </a>
    </section>

    <section class="panel">
        <div class="toolbar">
            <div>
                <h2 class="panel-title">Course directory</h2>
                <p class="panel-caption">Search by course name to narrow the list.</p>
            </div>
            <div class="search-field">
                <label for="course-search">Search courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Try 'design' or 'Laravel'"
                    autocomplete="off"
                    data-search-url="{{ route('courses.search') }}"
                    data-course-base-url="{{ url('/courses') }}"
                >
            </div>
        </div>

        <p id="course-search-status" class="request-status" role="alert" hidden></p>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">Course</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Fee</th>
                        <th scope="col">Level</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <span class="table-primary">{{ $course->name }}</span>
                                <span class="table-secondary">{{ $course->description }}</span>
                            </td>
                            <td>{{ $course->duration }} hours</td>
                            <td>Rs. {{ number_format((float) $course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>
                                <span @class(['status-pill', 'status-pill--active' => $course->is_active, 'status-pill--inactive' => ! $course->is_active])>
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="text-link" href="{{ route('courses.show', $course) }}">View</a>
                                    <a class="text-link" href="{{ route('courses.edit', $course) }}">Edit</a>
                                    <form
                                        action="{{ route('courses.destroy', $course) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this course?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-button text-button--danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="6">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchStatus = document.querySelector('#course-search-status');
        let courseSearchTimeout;
        let courseSearchController = null;

        async function searchCourses(search) {
            courseSearchController?.abort();
            const controller = new AbortController();
            courseSearchController = controller;
            courseSearchStatus.hidden = true;

            const url = new URL(courseSearchInput.dataset.searchUrl, window.location.origin);
            url.search = new URLSearchParams({ search }).toString();

            try {
                const response = await fetch(url, { signal: controller.signal });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}.`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    const emptyRow = document.createElement('tr');
                    const emptyCell = document.createElement('td');
                    emptyCell.className = 'empty-state';
                    emptyCell.colSpan = 6;
                    emptyCell.textContent = 'No courses found.';
                    emptyRow.append(emptyCell);
                    courseResults.replaceChildren(emptyRow);
                    return;
                }

                courseResults.replaceChildren(...courses.map(buildCourseRow));
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchStatus.textContent = 'Courses could not be loaded. Please try again.';
                courseSearchStatus.hidden = false;
            } finally {
                if (courseSearchController === controller) {
                    courseSearchController = null;
                }
            }
        }

        function buildCourseRow(course) {
            const row = document.createElement('tr');
            const courseCell = document.createElement('td');
            const name = document.createElement('span');
            const description = document.createElement('span');
            name.className = 'table-primary';
            name.textContent = course.name;
            description.className = 'table-secondary';
            description.textContent = course.description ?? '';
            courseCell.append(name, description);
            row.append(courseCell);

            const durationCell = document.createElement('td');
            durationCell.textContent = `${course.duration} hours`;
            row.append(durationCell);

            const feeCell = document.createElement('td');
            feeCell.textContent = `Rs. ${Number(course.fee).toFixed(2)}`;
            row.append(feeCell);

            const difficultyCell = document.createElement('td');
            difficultyCell.textContent = course.difficulty;
            row.append(difficultyCell);

            const statusCell = document.createElement('td');
            const status = document.createElement('span');
            status.className = `status-pill ${course.is_active ? 'status-pill--active' : 'status-pill--inactive'}`;
            status.textContent = course.is_active ? 'Active' : 'Inactive';
            statusCell.append(status);
            row.append(statusCell);

            const actionsCell = document.createElement('td');
            const actions = document.createElement('div');
            actions.className = 'table-actions';
            const courseUrl = `${courseSearchInput.dataset.courseBaseUrl}/${encodeURIComponent(course.id)}`;
            actions.append(
                createCourseLink(courseUrl, 'View'),
                createCourseLink(`${courseUrl}/edit`, 'Edit'),
                createCourseDeleteForm(courseUrl),
            );
            actionsCell.append(actions);
            row.append(actionsCell);

            return row;
        }

        function createCourseLink(href, label) {
            const link = document.createElement('a');
            link.className = 'text-link';
            link.href = href;
            link.textContent = label;
            return link;
        }

        function createCourseDeleteForm(action) {
            const form = document.createElement('form');
            const token = document.createElement('input');
            const method = document.createElement('input');
            const button = document.createElement('button');
            form.action = action;
            form.method = 'POST';
            form.onsubmit = () => window.confirm('Are you sure you want to delete this course?');
            token.type = 'hidden';
            token.name = '_token';
            token.value = document.querySelector('meta[name="csrf-token"]').content;
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';
            button.className = 'text-button text-button--danger';
            button.type = 'submit';
            button.textContent = 'Delete';
            form.append(token, method, button);
            return form;
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);
            courseSearchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
        });
    </script>
@endsection
