
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute Management System')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        nav {
            background: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px #ddd;
        }

        nav a {
            text-decoration: none;
            margin-left: 15px;
            color: #2563eb;
        }

        button {
            padding: 8px 14px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        main {
            padding: 25px;
        }

        .success {
            color: green;
            padding: 10px;
        }
    </style>
</head>

<body>

    <nav>
        <strong>Training Institute Management System</strong>

        <div>
            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}">Students</a>
                <a href="{{ route('courses.index') }}">Courses</a>

                <form method="POST" action="{{ route('logout') }}"
                      style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <main>
        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>

</body>
</html>
