
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Course List</h1>
                <p class="mt-2 text-sm text-gray-600">Browse, search, edit, and manage available courses.</p>
            </div>

            <a
                href="{{ route('courses.create') }}"
                class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-blue-700"
            >
                Add Course
            </a>
        </div>

        {{-- Workshop 5: Course Search --}}
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
            <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="w-full min-w-[760px] text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">ID</th>
                        <th class="px-4 py-3 text-left font-semibold">Name</th>
                        <th class="px-4 py-3 text-left font-semibold">Description</th>
                        <th class="px-4 py-3 text-left font-semibold">Duration</th>
                        <th class="px-4 py-3 text-left font-semibold">Fee</th>
                        <th class="px-4 py-3 text-left font-semibold">Difficulty</th>
                        <th class="px-4 py-3 text-left font-semibold">Active</th>
                        <th class="px-4 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $course->description }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->fee }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                            <td class="whitespace-nowrap px-4 py-3">
                                <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800">
                                    View
                                </a>

                                @can('manage-course', $course)
                                    <a href="{{ route('courses.edit', $course) }}" class="ml-3 font-medium text-blue-600 hover:text-blue-800">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('courses.destroy', $course) }}"
                                        method="POST"
                                        style="display:inline;"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            onclick="return confirm('Are you sure you want to delete this course?')"
                                            class="ml-3 cursor-pointer font-medium text-red-600 hover:text-red-800"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('course-search');
        const courseResults = document.getElementById('course-results');

        const searchUrl = @json(route('courses.search'));
        const showUrl = @json(route('courses.show', ['course' => '__ID__']));
        const editUrl = @json(route('courses.edit', ['course' => '__ID__']));
        const deleteUrl = @json(route('courses.destroy', ['course' => '__ID__']));
        const csrfToken = @json(csrf_token());

        let searchTimeout = null;
        let courseController = null;

        // Escape text before inserting it into HTML.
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

        // Build one course table row.
        function buildTableRow(course) {
            const id = encodeURIComponent(course.id);
            const manageActions = course.can_manage ? `
                        <a href="${editUrl.replace('__ID__', id)}" class="ml-3 font-medium text-blue-600 hover:text-blue-800">Edit</a>

                        <form
                            action="${deleteUrl.replace('__ID__', id)}"
                            method="POST"
                            style="display:inline;"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button
                                type="submit"
                                onclick="return confirm('Are you sure you want to delete this course?')"
                                class="ml-3 cursor-pointer font-medium text-red-600 hover:text-red-800"
                            >
                                Delete
                            </button>
                        </form>
            ` : '';

            return `
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHTML(course.name)}</td>
                    <td class="px-4 py-3 text-gray-600">${escapeHTML(course.description)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(course.fee)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHTML(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="${showUrl.replace('__ID__', id)}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                        ${manageActions}
                    </td>
                </tr>
            `;
        }

        // Search courses using Fetch API.
        async function searchCourses(search) {

            // Cancel the previous request if it is still running.
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(
                    `${searchUrl}?${params.toString()}`,
                    {
                        signal: courseController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="8">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="8">Unable to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        // Debounce search input.
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(searchInput.value.trim());
            }, 300);

        });
    </script>

@endsection
