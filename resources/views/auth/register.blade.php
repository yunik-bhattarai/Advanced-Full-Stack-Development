
@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Create an Account</h1>

            <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-5">
                @csrf

                <x-form-input
                    name="name"
                    label="Full Name:"
                    :value="old('name')"
                    required
                />

                <x-form-input
                    name="email"
                    label="Email Address:"
                    type="email"
                    :value="old('email')"
                    required
                />

                <x-form-input
                    name="password"
                    label="Password:"
                    type="password"
                    required
                />

                <x-form-input
                    name="password_confirmation"
                    label="Confirm Password:"
                    type="password"
                    required
                />

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Register
                </button>
            </form>

            @if ($errors->any())
                <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">Login here</a>
            </p>
        </div>
    </div>
@endsection
