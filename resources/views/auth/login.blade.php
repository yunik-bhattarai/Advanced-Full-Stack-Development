
@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Login</h1>

            <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-5">
                @csrf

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

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Login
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
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800">Register here</a>
            </p>
        </div>
    </div>
@endsection
