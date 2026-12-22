<aside class="w-full md:w-64 md:min-h-screen shrink-0 bg-gray-900 text-white p-6">
    <div class="text-2xl font-bold mb-10">
        Task Manager
    </div>

    <nav class="space-y-3">

        @auth
            <a href="{{ route('tasks.index') }}"
                class="block rounded-lg px-4 py-3 transition hover:bg-gray-700 {{ request()->routeIs('tasks.index') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                Tasks
            </a>

            <a href="{{ route('tasks.create') }}"
                class="block rounded-lg px-4 py-3 transition hover:bg-gray-700 {{ request()->routeIs('tasks.create') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                Create Task
            </a>

            <div class="mt-8 border-t border-gray-700 pt-5">
                <p class="px-4 py-2 text-sm text-gray-400">
                    Logged in as
                </p>

                <div class="px-4 py-2 font-semibold">
                    {{ auth()->user()->name }}
                </div>

                <form action="{{ route('logout') }}" method="POST" class="mt-3 px-4">
                    @csrf
                    <x-button type="submit" variant="outline">
                        Log out
                    </x-button>
                </form>
            </div>
        @endauth

        @guest
            <a href="{{ route('login') }}"
                class="block rounded-lg px-4 py-3 text-gray-300 transition hover:bg-gray-700 hover:text-white">
                Log in
            </a>

            <a href="{{ route('register') }}"
                class="block rounded-lg px-4 py-3 text-gray-300 transition hover:bg-gray-700 hover:text-white">
                Register
            </a>
        @endguest

    </nav>
</aside>
