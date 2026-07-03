<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | {{ config('app.name', 'Azucartrack') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page">
    <main class="login-shell" aria-label="Crop monitoring login">
        <section class="login-panel" aria-labelledby="login-title">
            <div class="login-brand">
                <h1 id="login-title">Crop Monitoring System</h1>
                <p>Manage your farms efficiently</p>
            </div>

            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf

                <label class="field-group" for="login">
                    <span>Username / Phone Number</span>
                    <span class="input-wrap">
                        <svg aria-hidden="true" viewBox="0 0 24 24">
                            <path d="M15.75 7.5A3.75 3.75 0 1 1 12 3.75a3.75 3.75 0 0 1 3.75 3.75Z"/>
                            <path d="M4.75 20.25a7.25 7.25 0 0 1 14.5 0"/>
                        </svg>
                        <input id="login" type="text" name="login" autocomplete="username" placeholder="Enter username or phone number" required>
                    </span>
                    @error('login')
                        <strong class="field-error">{{ $message }}</strong>
                    @enderror
                </label>

                <label class="field-group" for="password">
                    <span>Password</span>
                    <span class="input-wrap">
                        <svg aria-hidden="true" viewBox="0 0 24 24">
                            <path d="M7 10V8a5 5 0 0 1 10 0v2"/>
                            <path d="M6.75 10h10.5A1.75 1.75 0 0 1 19 11.75v6.5A1.75 1.75 0 0 1 17.25 20H6.75A1.75 1.75 0 0 1 5 18.25v-6.5A1.75 1.75 0 0 1 6.75 10Z"/>
                        </svg>
                        <input id="password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required>
                        <button class="icon-button" type="button" aria-label="Show password">
                            <svg aria-hidden="true" viewBox="0 0 24 24">
                                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                <path d="M12 15.25A3.25 3.25 0 1 0 12 8.75a3.25 3.25 0 0 0 0 6.5Z"/>
                            </svg>
                        </button>
                    </span>
                    @error('password')
                        <strong class="field-error">{{ $message }}</strong>
                    @enderror
                </label>

                <div class="form-options">
                    <label class="remember-option">
                        <input type="checkbox" name="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="#">Forgot Password?</a>
                </div>

                <button class="login-submit" type="submit">Login</button>
            </form>
        </section>

        <section class="farm-panel" aria-label="Smart farming introduction">
            <div class="farm-content">
                <h2>Smart Farming<br>Starts Here</h2>
                <p>Monitor crops, track growth, and optimize your harvest with AI-powered insights</p>
            </div>

            <div class="leaf-markers" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </section>
    </main>

    <script>
        document.querySelector('.icon-button')?.addEventListener('click', function () {
            const input = document.querySelector('#password');
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            this.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>
