<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        @auth
            <a href="{{ route('students.index') }}">Students</a> |
            <a href="{{ route('courses.index') }}">Courses</a> |
            <span>Welcome, {{ auth()->user()->name }}</span> |

            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}">Login</a> |
            <a href="{{ route('register') }}">Register</a>
        @endguest
    </nav>

    <hr>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    {{ $slot }}
</body>
</html>
