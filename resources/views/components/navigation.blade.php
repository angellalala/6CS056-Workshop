
<aside class="w-full md:w-64 md:shrink-0 bg-gray-900 text-gray-100 p-4">

    <div class="text-xl font-bold px-3 py-4 mb-4">
        Task Manager
    </div>

    <nav class="space-y-2">

        @auth
        <a href="{{ route('tasks.index') }}"
           class="block px-3 py-2 rounded-md hover:bg-gray-700">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
           class="block px-3 py-2 rounded-md hover:bg-gray-700">
            Create Task
        </a>

        <div class="border-t border-gray-700 mt-6 pt-4">

            <div class="px-3 mb-3 text-sm text-gray-300">
                Logged In As: {{ auth()->user()->name }}
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <x-button type="submit">Log out</x-button>
            </form>

        </div>
        @endauth

        @guest
        <a href="{{ route('login') }}"
           class="block px-3 py-2 rounded-md hover:bg-gray-700">
            Log in
        </a>

        <a href="{{ route('register') }}"
           class="block px-3 py-2 rounded-md hover:bg-gray-700">
            Register
        </a>
        @endguest

    </nav>

</aside>
