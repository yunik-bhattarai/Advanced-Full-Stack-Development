@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <div class="mx-auto max-w-4xl">
        <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Course Details</h1>

        <div class="mt-6 rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->id }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Description</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->description }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Duration</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->duration }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Fee</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->fee }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->difficulty }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Active</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
                @can('manage-course', $course)
                    <a
                        href="{{ route('courses.edit', $course) }}"
                        class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-blue-700"
                    >
                        Edit Course
                    </a>
                @endcan

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                >
                    Back to Course List
                </a>
            </div>
        </div>
    </div>

@endsection