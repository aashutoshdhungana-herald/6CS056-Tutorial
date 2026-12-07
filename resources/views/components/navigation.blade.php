<aside>
    <div>
        Task Manager
    </div>
    <nav>
        @auth
        <a href="{{ route('tasks.index') }}">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}">
            Create Task
        </a>

        <div>Logged In As: {{ auth()->user()->name }}</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <x-button type="submit">Log out</x-button>
        </form>
        @endauth

        @guest
        <a href="{{ route('login') }}">Log in</a>
        <a href="{{ route('register') }}">Register</a>
        @endguest
    </nav>

</aside>