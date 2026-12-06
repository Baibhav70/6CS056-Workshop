<x-layouts.app title="Home">
    <h1>Training Institute Management System</h1>

    @auth
        <p>Welcome back, {{ auth()->user()->name }}.</p>
        <a href="{{ route('courses.index') }}" class="btn">Go to Courses</a>
        <a href="{{ route('students.index') }}" class="btn">Go to Students</a>
    @endauth

    @guest
        <p>Please log in or register to manage courses and students.</p>
        <a href="{{ route('login') }}" class="btn">Log In</a>
        <a href="{{ route('register') }}" class="btn">Register</a>
    @endguest
</x-layouts.app>
