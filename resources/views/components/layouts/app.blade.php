<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Task Manager' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!--    <link rel="stylesheet" href="{{ asset('css/app.css') }}">-->
</head>

<body>

    <div>

        <x-navigation />

        <div>

            <header>
                Task Management System
            </header>

            <main>

                {{ $slot }}

            </main>

        </div>
    </div>
    @stack("scripts")
</body>

</html>