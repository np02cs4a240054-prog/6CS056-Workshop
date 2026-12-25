<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Training Institute Management System')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-100 text-gray-800">

    <!-- Navigation Bar -->
    <nav class="bg-gray-800 text-white px-6 py-4 shadow-md">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">

            <a href="{{ url('/') }}" class="text-lg font-bold">
                Training Institute Management System
            </a>

            <div class="flex flex-wrap items-center justify-center gap-4">

                @guest
                    <a href="{{ route('register') }}"
                       class="text-gray-200 hover:text-blue-300 transition">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="text-gray-200 hover:text-blue-300 transition">
                        Login
                    </a>
                @endguest

                @auth
                    <a href="{{ route('students.index') }}"
                       class="text-gray-200 hover:text-blue-300 transition">
                        Students
                    </a>

                    <a href="{{ route('courses.index') }}"
                       class="text-gray-200 hover:text-blue-300 transition">
                        Courses
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 rounded-md border border-green-200 bg-green-100 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Page Content -->
        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-white py-4 text-center text-sm text-gray-500">
        <p>
            &copy; {{ date('Y') }} Training Institute Management System.
            All rights reserved.
        </p>
    </footer>

</body>
</html>
