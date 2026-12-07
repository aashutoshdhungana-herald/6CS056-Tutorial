<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Task Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="min-h-screen md:flex">

        <x-navigation />

        <div class="flex-1">

            <header class="border-b border-gray-200 bg-white px-6 py-4">
                <h1 class="text-xl font-semibold">
                    Task Management System
                </h1>
            </header>

            <main class="p-6">
                {{ $slot }}
            </main>

        </div>
    </div>

    @stack("scripts")

</body>

</html>