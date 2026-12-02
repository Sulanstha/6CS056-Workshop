<nav class="navbar">

    <div class="navbar-brand">
        <a href="{{ route('courses.index') }}">
            Training Institute
        </a>
    </div>

    <div class="navbar-links">

        @guest
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
        <a href="{{ route('courses.index') }}">Courses</a>
        <a href="{{ route('students.index') }}">Students</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
        @endauth

    </div>

</nav>