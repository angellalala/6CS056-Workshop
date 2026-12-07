<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Training Institute')</title>
</head>

<body>

    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        |
        <a href="{{ route('contacts.index') }}">Contacts</a>
    </nav>

    <hr>

    <main>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @yield('content')

    </main>

    <hr>

    <footer>
        <p>Training Institute Management System</p>
    </footer>

</body>

</html>
