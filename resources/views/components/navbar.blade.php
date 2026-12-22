<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ route('login') }}" class="text-lg font-semibold text-white hover:text-gray-200">
            Training Institute
        </a>

        <div class="flex flex-col gap-2 text-sm md:flex-row md:items-center md:gap-1">
            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}"
                >
                    Students
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}"
                >
                    Courses
                </a>

                <span class="px-3 py-2 text-gray-300">
                    Welcome, {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-md px-3 py-2 text-gray-200 hover:bg-gray-700 hover:text-white"
                    >
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200' }}"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200' }}"
                >
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>
