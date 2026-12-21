<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">

    <!-- Navigation Bar -->
    <nav class="bg-gray-900 text-white shadow">
        <div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200">
                Training Institute
            </a>

            <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4 text-sm">
                @auth
                    <a href="{{ route('students.index') }}"
                       class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Students
                    </a>
                    <a href="{{ route('courses.index') }}"
                       class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Courses
                    </a>
                    <span class="px-3 py-1.5 text-gray-400">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1.5 rounded-md text-gray-300 hover:bg-red-600 hover:text-white transition cursor-pointer">
                            Log out
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}"
                       class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('register') ? 'bg-gray-700 text-white font-semibold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Register
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if(session('success'))
            <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-4 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Training Institute Management System
    </footer>

</body>
</html>