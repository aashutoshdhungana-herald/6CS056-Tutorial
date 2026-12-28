
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>@yield('title', 'Hardware API Explorer')</title>

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style>
            body { font-family: Arial, Helvetica, sans-serif; background-color: #f8fafc; }
            button { cursor: pointer; }
            button:disabled { cursor: not-allowed; opacity: .5; }
            .panel { border: 1px solid #e2e8f0; border-radius: .75rem; background: #fff; padding: 1.25rem; box-shadow: 0 1px 2px #0f172a0d; }
            .section-title { font-size: 1.25rem; font-weight: 700; color: #1e293b; }
            .field-label { font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: #64748b; }
            .field-value { margin-top: .5rem; font-size: 1.125rem; font-weight: 600; color: #1e293b; }
            .action-button { border-radius: .5rem; padding: .625rem 1rem; font-size: .875rem; font-weight: 600; }
            .primary-button { background: #2563eb; color: white; }
            .primary-button:hover { background: #1d4ed8; }
            .secondary-button { border: 1px solid #cbd5e1; background: white; color: #334155; }
            .secondary-button:hover { background: #f8fafc; }
        </style>
    @endif
</head>

<body class="min-h-screen text-slate-800">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-slate-900 p-6 text-white md:min-h-screen md:w-64">

            <div class="mb-10">
                <h1 class="text-xl font-bold">
                    Hardware
                </h1>
            </div>

            <nav class="space-y-2">

                <a href="#dashboard"
                   class="block rounded-lg bg-slate-800 px-4 py-3 text-sm">
                    Dashboard
                </a>

                <a href="#geolocation"
                   class="block rounded-lg px-4 py-3 text-sm hover:bg-slate-800">
                    Geolocation
                </a>

                <a href="#camera-section"
                   class="block rounded-lg px-4 py-3 text-sm hover:bg-slate-800">
                    Camera
                </a>

            </nav>
        </aside>

        <!-- Main Content -->
        <main class="min-w-0 flex-1">

            <!-- Header -->
            <header class="border-b border-slate-200 bg-white px-6 py-5">

                <div class="flex flex-wrap items-center justify-between gap-3">

                    <div>
                        <h2 class="text-lg font-bold">
                            @yield('page-heading', 'Dashboard')
                        </h2>
                    </div>
                </div>

            </header>

            <!-- Page Content -->
            <div class="p-5 md:p-8">

                @yield('content')

            </div>

        </main>

    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
        <script>{!! file_get_contents(resource_path('js/app.js')) !!}</script>
    @endif

</body>
</html>
