<aside class="w-full bg-gray-900 p-6 text-white md:w-64 md:shrink-0">

    <div class="mb-8 text-2xl font-bold">
        Task Manager
    </div>

    <nav class="space-y-2">

        @auth
        <a href="{{ route('tasks.index') }}"
            class="block rounded px-4 py-2 hover:bg-gray-700">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
            class="block rounded px-4 py-2 hover:bg-gray-700">
            Create Task
        </a>

        <div class="mt-8 border-t border-gray-700 pt-4">
            <p class="mb-3 text-sm text-gray-400">
                Logged in as
            </p>

            <p class="mb-4 font-medium">
                {{ auth()->user()->name }}
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <x-button type="submit">
                    Log out
                </x-button>
            </form>
        </div>
        @endauth

        @guest
        <a href="{{ route('login') }}"
            class="block rounded px-4 py-2 hover:bg-gray-700">
            Log in
        </a>

        <a href="{{ route('register') }}"
            class="block rounded px-4 py-2 hover:bg-gray-700">
            Register
        </a>
        @endguest

    </nav>

</aside>