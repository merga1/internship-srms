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

                                        <!-- Select User Pill -->
                                        <div class="pill-input-group">
                                            <select name="role" aria-label="User role" required>
                                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select User</option>
                                                <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                                                <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                                                <option value="parent" {{ old('role') === 'parent' ? 'selected' : '' }}>Parent</option>
                                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                                            </select>
                                        </div>

                                        <!-- Email Pill -->
                                        <div class="pill-input-group">
                                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Email">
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
                <div class="footer-grid">
                    <!-- Column 1: Brand & Newsletter -->
                    <div class="footer-col brand-col">
                        <img src="{{ asset('assets/images/srms-logo.png') }}" class="footer-logo" alt="SRMS Logo">
                        <div class="newsletter-box">
                            <input type="email" placeholder="Enter your email" aria-label="Newsletter email" class="newsletter-input">
                            <button type="button" class="newsletter-btn" aria-label="Subscribe"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>

                    <!-- Column 2: Sitemap -->
                    <div class="footer-col">
                        <h4>Sitemap</h4>
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Features</a></li>
                            <li><a href="#">Academy Portal</a></li>
                        </ul>
                    </div>

                    <!-- Column 3: Legal -->
                    <div class="footer-col">
                        <h4>Legal</h4>
                        <ul>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Service</a></li>
                            <li><a href="#">Cookie Policy</a></li>
                        </ul>
                    </div>

                    <!-- Column 4: Contact -->
                    <div class="footer-col contact-col">
                        <h4>Contact Info</h4>
                        <p><i class="fas fa-location-dot"></i> <span>123 Academy Road, New York, NY</span></p>
                        <p><i class="fas fa-phone"></i> <span>+1 (234) 567-890</span></p>
                        <p><i class="fas fa-envelope"></i> <span>support@srms.academy</span></p>
                    </div>

                    <!-- Column 5: Social Media -->
                    <div class="footer-col social-col">
                        <h4>Follow Us</h4>
                        <div class="social-icons">
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        </div>
                        <div class="copyright-container">
                            <p class="copyright">&copy; {{ date('Y') }} SRMS - Student Result Management System</p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

    </body>
</html>
