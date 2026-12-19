
<nav class="bg-gray-900 text-white px-4 py-4">

    <div class="max-w-7xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        {{-- Application Name --}}
        <div class="text-xl font-bold">
            Training Institute
        </div>

        {{-- Navigation Links --}}
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-3">

            @guest
                <a
                    href="/register"
                    class="px-3 py-2 rounded-md transition hover:bg-gray-700
                    {{ request()->is('register') ? 'bg-blue-600' : '' }}">
                    Register
                </a>

                <a
                    href="/login"
                    class="px-3 py-2 rounded-md transition hover:bg-gray-700
                    {{ request()->is('login') ? 'bg-blue-600' : '' }}">
                    Login
                </a>
            @endguest

            @auth
                <a
                    href="/courses"
                    class="px-3 py-2 rounded-md transition hover:bg-gray-700
                    {{ request()->is('courses*') ? 'bg-blue-600' : '' }}">
                    Courses
                </a>

                <a
                    href="/students"
                    class="px-3 py-2 rounded-md transition hover:bg-gray-700
                    {{ request()->is('students*') ? 'bg-blue-600' : '' }}">
                    Students
                </a>

                {{-- Logout --}}
                <form action="/logout" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="px-3 py-2 rounded-md bg-red-600 hover:bg-red-700 text-white transition cursor-pointer">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>

    </div>

</nav>
