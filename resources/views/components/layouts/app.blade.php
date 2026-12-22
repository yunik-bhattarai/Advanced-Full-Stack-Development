<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Task Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen">

    <div class="app-layout flex flex-col md:flex-row min-h-screen">

        <x-navigation />

        <div class="main-content flex-1 min-w-0">

            <header class="topbar bg-white border-b border-gray-200 px-6 py-5">
                Task Management System
            </header>

            <main class="content p-6">
                {{ $slot }}
            </main>

        </div>

    </div>

    @stack('scripts')

</body>

</html>
