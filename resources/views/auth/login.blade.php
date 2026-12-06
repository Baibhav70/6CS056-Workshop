<x-layouts.app title="Log In">
    <h1>Log In</h1>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" />
        <button type="submit" class="btn">Log In</button>
        <a href="{{ route('register') }}">Need an account? Register</a>
    </form>
</x-layouts.app>
