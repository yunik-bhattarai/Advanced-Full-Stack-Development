@extends('layouts.app')

@section('title', 'Add Course')

@section('content')

    <div class="mx-auto max-w-2xl">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Add Course</h1>

            @include('partials.errors')

            <form action="{{ route('courses.store') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <x-form-input name="name" label="Name:" :value="old('name')" />

                <x-form-textarea name="description" label="Description:" :value="old('description')" />

                <x-form-input
                    name="duration"
                    label="Duration:"
                    type="number"
                    :value="old('duration')"
                    min="1"
                />

                <x-form-input
                    name="fee"
                    label="Fee:"
                    type="number"
                    :value="old('fee')"
                    step="0.01"
                    min="0"
                />

                <x-form-select
                    name="difficulty"
                    label="Difficulty:"
                    :options="['' => 'Select Difficulty', 'Easy' => 'Easy', 'Medium' => 'Medium', 'Hard' => 'Hard']"
                    :selected="old('difficulty')"
                />

                <div>
                    <input type="hidden" name="is_active" value="0">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', '1') == '1' ? 'checked' : '' }}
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
                        Save Course
                    </button>

                    <a
                        href="{{ route('courses.index') }}"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Back to Course List
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection