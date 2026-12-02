<x-layouts.app title="Login">

    <div class="auth-card">

        <h1>Welcome Back</h1>
        <p class="auth-subtitle">Login to your account</p>

        @if ($errors->any())
        <div class="error-message">
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required>
            </div>

            <button type="submit" class="auth-button">
                Login
            </button>
        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>

    </div>

</x-layouts.app>