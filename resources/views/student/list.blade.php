@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <section class="page-heading">
        <div>
            <p class="eyebrow">Community directory</p>
            <h1>Students</h1>
            <p class="page-intro">Find people in your learning community.</p>
        </div>
        <a class="button button--primary" href="{{ route('students.create') }}">
            <span aria-hidden="true">+</span> Add a student
        </a>
    </section>

    <section class="panel">
        <div class="toolbar">
            <div>
                <h2 class="panel-title">Student directory</h2>
                <p class="panel-caption">Search by name, email, or phone number.</p>
            </div>
            <div class="search-field">
                <label for="student-search">Search students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search the directory"
                    autocomplete="off"
                    data-data-url="{{ route('students.data') }}"
                    data-student-base-url="{{ url('/students') }}"
                >
            </div>
        </div>

        <p id="student-request-status" class="request-status" role="status">Loading students...</p>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Student</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div class="pagination" id="student-pagination">
            <button class="button button--secondary" type="button" id="student-previous" disabled>
                Previous
            </button>
            <span class="page-indicator" id="student-page" aria-live="polite">Page 1</span>
            <button class="button button--secondary" type="button" id="student-next" disabled>
                Next
            </button>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentRequestStatus = document.querySelector('#student-request-status');
        const studentPreviousButton = document.querySelector('#student-previous');
        const studentNextButton = document.querySelector('#student-next');
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            studentController?.abort();
            const controller = new AbortController();
            studentController = controller;
            studentRequestStatus.textContent = 'Loading students...';
            studentRequestStatus.setAttribute('role', 'status');
            studentRequestStatus.hidden = false;

            const url = new URL(studentSearchInput.dataset.dataUrl, window.location.origin);
            url.search = new URLSearchParams({
                search: studentSearchInput.value.trim(),
                page: String(page),
            }).toString();

            try {
                const response = await fetch(url, { signal: controller.signal });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}.`);
                }

                const data = await response.json();
                studentTableBody.replaceChildren(...renderStudents(data));
                studentRequestStatus.hidden = true;
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentRequestStatus.setAttribute('role', 'alert');
                studentRequestStatus.textContent = 'Students could not be loaded. Please try again.';
                studentRequestStatus.hidden = false;
            } finally {
                if (studentController === controller) {
                    studentController = null;
                }
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                const emptyRow = document.createElement('tr');
                const emptyCell = document.createElement('td');
                emptyCell.className = 'empty-state';
                emptyCell.colSpan = 5;
                emptyCell.textContent = 'No students found.';
                emptyRow.append(emptyCell);
                return [emptyRow];
            }

            return data.students.map((student) => {
                const row = document.createElement('tr');
                const idCell = document.createElement('td');
                idCell.className = 'table-id';
                idCell.textContent = student.id;
                row.append(idCell);

                const nameCell = document.createElement('td');
                nameCell.className = 'table-primary';
                nameCell.textContent = student.name;
                row.append(nameCell);

                const emailCell = document.createElement('td');
                emailCell.textContent = student.email;
                row.append(emailCell);

                const phoneCell = document.createElement('td');
                phoneCell.textContent = student.phone;
                row.append(phoneCell);

                const actionsCell = document.createElement('td');
                const actions = document.createElement('div');
                actions.className = 'table-actions';
                const studentUrl = `${studentSearchInput.dataset.studentBaseUrl}/${encodeURIComponent(student.id)}`;
                actions.append(
                    createStudentLink(studentUrl, 'View'),
                    createStudentLink(`${studentUrl}/edit`, 'Edit'),
                    createStudentDeleteForm(studentUrl),
                );
                actionsCell.append(actions);
                row.append(actionsCell);
                return row;
            });
        }

        function createStudentLink(href, label) {
            const link = document.createElement('a');
            link.className = 'text-link';
            link.href = href;
            link.textContent = label;
            return link;
        }

        function createStudentDeleteForm(action) {
            const form = document.createElement('form');
            const token = document.createElement('input');
            const method = document.createElement('input');
            const button = document.createElement('button');
            form.action = action;
            form.method = 'POST';
            form.onsubmit = () => window.confirm('Are you sure you want to delete this student?');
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

        function updateStudentPagination(currentPage, lastPage) {
            studentPreviousButton.disabled = currentPage === 1;
            studentNextButton.disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));

        studentNextButton.addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        studentPreviousButton.addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
@endsection
