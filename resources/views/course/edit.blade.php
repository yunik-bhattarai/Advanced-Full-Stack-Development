@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

    <div class="mx-auto max-w-2xl">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Edit Course</h1>

            @include('partials.errors')

            <form action="{{ route('courses.update', $course) }}" method="POST" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <x-form-input name="name" label="Name:" :value="old('name', $course->name)" />

                <x-form-textarea
                    name="description"
                    label="Description:"
                    :value="old('description', $course->description)"
                />

                <x-form-input
                    name="duration"
                    label="Duration:"
                    type="number"
                    :value="old('duration', $course->duration)"
                    min="1"
                />

                <x-form-input
                    name="fee"
                    label="Fee:"
                    type="number"
                    :value="old('fee', $course->fee)"
                    step="0.01"
                    min="0"
                />

                <x-form-select
                    name="difficulty"
                    label="Difficulty:"
                    :options="['Easy' => 'Easy', 'Medium' => 'Medium', 'Hard' => 'Hard']"
                    :selected="old('difficulty', $course->difficulty)"
                />

                <div>
                    <input type="hidden" name="is_active" value="0">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        >
                        Active
                    </label>
                </div>

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Update Course
                    </button>

                    <a
                        href="{{ route('courses.show', $course) }}"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection