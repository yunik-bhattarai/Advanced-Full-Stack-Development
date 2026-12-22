@extends('layouts.app')

@section('title', 'Add Student')

@section('content')

    <div class="mx-auto max-w-2xl">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Add Student</h1>

            @include('partials.errors')

            <form action="{{ route('students.store') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <x-form-input name="name" label="Name:" :value="old('name')" />

                <x-form-input name="email" label="Email:" type="email" :value="old('email')" />

                <x-form-input name="phone" label="Phone:" :value="old('phone')" />

                <x-form-input
                    name="date_of_birth"
                    label="Date of Birth:"
                    type="date"
                    :value="old('date_of_birth')"
                />

                <x-form-textarea name="address" label="Address:" :value="old('address')" />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >
                        Save Student
                    </button>

                    <a
                        href="{{ route('students.index') }}"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
                    >
                        Back to Student List
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection