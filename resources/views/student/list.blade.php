
@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <h1>Student List</h1>

    @include('partials.errors')

    <p>
        <a href="{{ route('students.create') }}">Add Student</a>
        |
        <a href="{{ route('students.export') }}">Export CSV</a>
    </p>

    <h3>Import Students from CSV</h3>

    <form
        action="{{ route('students.import') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <input
            type="file"
            name="csv_file"
            accept=".csv,.txt"
            required
        >

        <button type="submit">Import CSV</button>
    </form>

    <br>

    {{-- Workshop 5: Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students by name..."
        >
    </div>

    {{-- Student Table --}}
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="7">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <br>

    {{-- Student Pagination --}}
    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
    </div>

    <script>
        // DOM elements
        const studentSearch = document.getElementById('student-search');
        const studentTableBody = document.getElementById('student-table-body');
        const previousButton = document.getElementById('student-previous');
        const nextButton = document.getElementById('student-next');
        const studentPageLabel = document.getElementById('student-page');

        // Laravel route URLs
        const studentDataUrl = @json(route('students.data'));
        const studentShowUrl = @json(route('students.show', ['student' => '__ID__']));
        const studentEditUrl = @json(route('students.edit', ['student' => '__ID__']));
        const studentDeleteUrl = @json(route('students.destroy', ['student' => '__ID__']));
        const csrfToken = @json(csrf_token());

        // Global state
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        // Escape HTML to prevent unsafe content insertion.
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        // Render student rows.
        function renderStudents(students) {

            if (students.length === 0) {
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">No students found.</td>
                    </tr>
                `;
                return;
            }

            studentTableBody.innerHTML = students.map(student => {

                const id = encodeURIComponent(student.id);

                const dateOfBirth = student.date_of_birth
                    ? escapeHTML(String(student.date_of_birth).substring(0, 10))
                    : '';

                return `
                    <tr>
                        <td>${escapeHTML(student.id)}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>
                        <td>${dateOfBirth}</td>
                        <td>${escapeHTML(student.address)}</td>

                        <td>
                            <a href="${studentShowUrl.replace('__ID__', id)}">
                                View
                            </a>

                            <a href="${studentEditUrl.replace('__ID__', id)}">
                                Edit
                            </a>

                            <form
                                action="${studentDeleteUrl.replace('__ID__', id)}"
                                method="POST"
                                style="display:inline;"
                            >
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button
                                    type="submit"
                                    onclick="return confirm('Are you sure you want to delete this student?')"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Update Previous and Next buttons.
        function updateStudentPagination(currentPage, lastPage) {

            currentStudentPage = currentPage;
            lastStudentPage = lastPage;

            studentPageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;
        }

        // Load students using Fetch API.
        async function loadStudents(page = 1) {

            // Cancel the previous request.
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: studentSearch.value.trim(),
                page: page
            });

            try {

                const response = await fetch(
                    `${studentDataUrl}?${params.toString()}`,
                    {
                        signal: studentController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                // Update table and pagination.
                renderStudents(data.students);

                updateStudentPagination(
                    data.current_page,
                    data.last_page
                );

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Previous page.
        previousButton.addEventListener('click', function () {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }

        });

        // Next page.
        nextButton.addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }

        });

        // Debounced student search.
        studentSearch.addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {

                // Start searching from page 1.
                loadStudents(1);

            }, 300);

        });

        // Load the first page when the document is ready.
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>

@endsection
