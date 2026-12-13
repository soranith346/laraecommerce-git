
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | HENGHOR CAR ACCESSORIES</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="login-page">

    <main class="login-card">

        <h2>
            Login <span>Account</span>
        </h2>

        <p class="login-subtitle">
            Enter your email and password to login
        </p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="session-message">
                {{ session('status') }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Enter your email address"
                    required
                    autofocus
                    autocomplete="username"
                >

                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >

                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me -->
            <label class="remember-option">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember_me"
                >
                Remember me
            </label>

            <!-- Login Button -->
            <button type="submit" class="login-button">
                Login to Account
            </button>

            <div class="divider">or</div>

            <!-- Back to Home -->
            <a href="{{ route('index') }}" class="home-button">
                ← Back to Home
            </a>

            <!-- Register -->
            @if (Route::has('register'))
                <p class="register-text">
                    Don't have an account?
                    <a href="{{ route('register') }}">
                        Register here
                    </a>
                </p>
            @endif

        </form>

    </main>

</body>
</html>
