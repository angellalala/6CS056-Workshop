
<nav class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4
                flex flex-col md:flex-row md:items-center
                md:justify-between gap-4">

        <span class="text-xl font-bold">
            Training Institute
        </span>

        <div class="flex flex-col md:flex-row md:items-center gap-3">

            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-slate-700
                   {{ request()->routeIs('register') ? 'bg-slate-700' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-slate-700
                   {{ request()->routeIs('login') ? 'bg-slate-700' : '' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-slate-700
                   {{ request()->routeIs('courses.*') ? 'bg-slate-700' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-slate-700
                   {{ request()->routeIs('students.*') ? 'bg-slate-700' : '' }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-md bg-slate-700
                                   hover:bg-slate-600 cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
