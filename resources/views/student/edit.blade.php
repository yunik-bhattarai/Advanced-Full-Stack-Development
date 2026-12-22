@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

    <div class="mx-auto max-w-2xl">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Edit Student</h1>

            @include('partials.errors')

            <form action="{{ route('students.update', $student) }}" method="POST" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <x-form-input name="name" label="Name:" :value="old('name', $student->name)" />

                <x-form-input
                    name="email"
                    label="Email:"
                    type="email"
                    :value="old('email', $student->email)"
                />

                <x-form-input name="phone" label="Phone:" :value="old('phone', $student->phone)" />

                <x-form-input
                    name="date_of_birth"
                    label="Date of Birth:"
                    type="date"
                    :value="old('date_of_birth', $student->date_of_birth?->format('Y-m-d'))"
                />

                <x-form-textarea
                    name="address"
                    label="Address:"
                    :value="old('address', $student->address)"
                />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Update Student
                    </button>

                    <a
                        href="{{ route('students.show', $student) }}"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection