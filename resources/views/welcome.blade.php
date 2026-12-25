
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Institute Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-100 text-gray-800">

    <!-- Navigation Bar -->
    <header class="bg-gray-800 text-white px-6 py-4 shadow-md">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">

            <a href="{{ url('/') }}" class="text-lg font-bold">
                Training Institute Management System
            </a>

            <nav class="flex items-center gap-4">

                @auth
                    <a href="{{ route('students.index') }}"
                       class="text-gray-200 hover:text-blue-300">
                        Students
                    </a>

                    <a href="{{ route('courses.index') }}"
                       class="text-gray-200 hover:text-blue-300">
                        Courses
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-gray-200 hover:text-blue-300">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                        Register
                    </a>
                @endauth

            </nav>
        </div>
    </header>

    <!-- Welcome Section -->
    <main class="flex-1 flex items-start justify-center px-6 pt-20">

        <div class="text-center max-w-3xl">

            <h1 class="text-3xl font-bold text-gray-800 mb-5">
                Welcome to Training Institute Management System
            </h1>

            <p class="text-lg text-gray-600 mb-8">
                Manage students and courses efficiently.
            </p>

            @auth
                <a href="{{ route('courses.index') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md shadow">
                    Go to Courses
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md shadow">
                    Login to Continue
                </a>
            @endauth

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-white py-4 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} Training Institute Management System.
        All rights reserved.
    </footer>

</body>
</html>
