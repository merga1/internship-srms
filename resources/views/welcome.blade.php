<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS - Academy Portal</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/images/srms-logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Expletus+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/welcome.css'])
    </head>
    <body class="antialiased">

        <div class="main-wrapper">
            <section class="auth-stage">
                <!-- Hero Image: compact banner on mobile/tablet, left split column on desktop -->
                <div class="hero-container">
                    <img src="{{ asset('assets/images/welcome-hero.png') }}" class="hero-image" alt="Student holding notebooks">
                    <div class="hero-overlay" aria-hidden="true"></div>
                </div>

                <!-- Login Portal -->
                <div class="login-section">
                    <div class="login-panel">
                        <div class="custom-form">
                            <div class="logo-wrap">
                                <img src="{{ asset('assets/images/srms-logo.png') }}" class="logo-img" alt="SRMS Logo">
                            </div>
                            <h1 class="welcome-title">
                                Welcome to Student Result Management System
                                <span class="login-subtitle">Login</span>
                            </h1>

                            @if (Route::has('login'))
                                @auth
                                    <div class="auth-summary">
                                        <div class="auth-avatar">
                                            @if(auth()->user()->avatar)
                                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                                            @else
                                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ urlencode(auth()->user()->name) }}" alt="{{ auth()->user()->name }}">
                                            @endif
                                        </div>
                                        <h2 class="auth-greeting">Hi, {{ auth()->user()->name }}!</h2>
                                        <a href="{{ route('dashboard') }}" class="login-btn-pill">
                                            Enter Dashboard
                                        </a>
                                    </div>
                                @else
                                    @if ($errors->any())
                                        <div class="auth-error-box" role="alert">
                                            <i class="fas fa-circle-exclamation"></i>
                                            <span>{{ $errors->first() }}</span>
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
                                        @csrf

                                        <!-- Email Pill -->
                                        <div class="pill-input-group">
                                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Email">
                                        </div>

                                        <!-- Password Pill -->
                                        <div class="pill-input-group">
                                            <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required autocomplete="current-password" placeholder="Password">
                                        </div>

                                        <!-- Show Password Row -->
                                        <div class="options-row">
                                            <label class="show-password-label">
                                                <input type="checkbox" @change="showPassword = !showPassword" class="sr-only">
                                                <span class="custom-checkbox"></span>
                                                <span>Show password</span>
                                            </label>
                                            @if (Route::has('password.request'))
                                                <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                                            @endif
                                        </div>

                                        <!-- Login Button -->
                                        <button type="submit" class="login-btn-pill">
                                            Login
                                        </button>

                                        <div class="footer-links">
                                            <p class="privacy-note">By logging in, you agree to our privacy statement</p>
                                        </div>
                                    </form>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <footer class="main-footer">
                <div class="footer-bar">
                    <div class="footer-brand">
                        <img src="{{ asset('assets/images/srms-logo.png') }}" class="footer-logo" alt="SRMS Logo">
                        <span class="copyright">&copy; {{ date('Y') }} SRMS Academy Portal</span>
                    </div>

                    <nav class="footer-nav" aria-label="Footer navigation">
                        <a href="#">About</a>
                        <a href="#">Features</a>
                        <a href="#">Privacy</a>
                        <a href="#">Terms</a>
                        <a href="mailto:support@srms.academy" class="footer-email">support@srms.academy</a>
                    </nav>

                    <div class="social-icons">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </footer>
        </div>

    </body>
</html>
