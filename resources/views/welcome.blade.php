<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Institute Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100">

    <header class="flex justify-between items-center p-6 bg-white shadow">
        <h1 class="text-xl font-bold">
            Training Institute Management System
        </h1>

        <nav class="flex items-center gap-4">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="text-blue-600">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="text-blue-600">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="bg-red-600 text-white px-4 py-2 rounded">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="text-blue-600">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                    Register
                </a>
            @endauth
        </nav>
    </header>

    <main class="text-center mt-24 px-6">
        <h2 class="text-3xl font-bold mb-4">
            Welcome to Training Institute Management System
        </h2>

        <p class="text-gray-600 mb-6">
            Manage students and courses efficiently.
        </p>

        @auth
            <a href="{{ route('courses.index') }}"
               class="bg-blue-600 text-white px-6 py-3 rounded">
                Go to Courses
            </a>
        @else
            <a href="{{ route('login') }}"
               class="bg-blue-600 text-white px-6 py-3 rounded">
                Login to Continue
            </a>
        @endauth
    </main>

</body>
</html>
