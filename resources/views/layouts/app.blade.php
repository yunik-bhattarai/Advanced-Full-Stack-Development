
<!DOCTYPE html>
<html class="h-full">
<head>
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-gray-50 text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col">
        <x-navbar />

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <x-alert />

            @yield('content')
        </main>

        <x-footer />
    </div>
</body>
</html>
