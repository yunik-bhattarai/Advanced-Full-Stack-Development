
@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Student List</h1>
                <p class="mt-2 text-sm text-gray-600">Search, import, export, and manage student records.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a
                    href="{{ route('students.create') }}"
                    class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-blue-700"
                >
                    Add Student
                </a>

                <a
                    href="{{ route('students.export') }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                >
                    Export CSV
                </a>
            </div>
        </div>

        @include('partials.errors')

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
            <h3 class="text-base font-semibold text-gray-900">Import Students from CSV</h3>

            <form
                action="{{ route('students.import') }}"
                method="POST"
                enctype="multipart/form-data"
                class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center"
            >
                @csrf

                <input
                    type="file"
                    name="csv_file"
                    accept=".csv,.txt"
                    required
                    class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:font-semibold file:text-gray-700 hover:file:bg-gray-200"
                >

                <button
                    type="submit"
                    class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                >
                    Import CSV
                </button>
            </form>
        </div>

        {{-- Workshop 5: Student Search --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
            <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students by name..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
            >
        </div>

        {{-- Student Table --}}
        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="w-full min-w-[760px] text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">ID</th>
                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">Phone</th>
                        <th class="px-4 py-3 text-left font-semibold">Date of Birth</th>
                        <th class="px-4 py-3 text-left font-semibold">Address</th>
                        <th class="px-4 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">Loading students...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Student Pagination --}}
        <div id="student-pagination" class="flex items-center justify-between gap-3">
            <button
                type="button"
                id="student-previous"
                disabled
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-gray-700">Page 1</span>

            <button
                type="button"
                id="student-next"
                disabled
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Next
            </button>
        </div>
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
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3">${escapeHTML(student.id)}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHTML(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHTML(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHTML(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${dateOfBirth}</td>
                        <td class="px-4 py-3">${escapeHTML(student.address)}</td>

                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="${studentShowUrl.replace('__ID__', id)}" class="font-medium text-blue-600 hover:text-blue-800">
                                View
                            </a>

                            <a href="${studentEditUrl.replace('__ID__', id)}" class="ml-3 font-medium text-blue-600 hover:text-blue-800">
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
                                    class="ml-3 cursor-pointer font-medium text-red-600 hover:text-red-800"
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
