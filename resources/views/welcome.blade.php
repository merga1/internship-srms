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
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="antialiased">
        
        <div class="main-wrapper">
            <!-- Left: Flipped Hero Image -->
            <div class="hero-container">
                <img src="{{ asset('assets/images/welcome-hero.png') }}" class="hero-image" alt="Hero">
            </div>


            <!-- Right: Login Portal -->
            <div class="login-section">
                <div class="login-panel">
                    <div class="custom-form">
                        <div class="flex justify-center mb-6">
                            <img src="{{ asset('assets/images/srms-logo.png') }}" class="logo-img" alt="SRM Logo">
                        </div>
                        <div class="welcome-title">
                            Welcome to Student Result Management System<br/>Login
                        </div>

                        @if (Route::has('login'))
                            @auth
                                <div class="text-center space-y-6">
                                    <div class="w-24 h-24 rounded-full border-4 border-white mx-auto shadow-lg overflow-hidden">
                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ auth()->user()->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <h2 class="text-2xl font-bold text-gray-800">Hi, {{ auth()->user()->name }}!</h2>
                                    <a href="{{ route('dashboard') }}" class="login-btn-pill">
                                        Enter Dashboard
                                    </a>
                                </div>
                            @else
                                <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
                                    @csrf

                                    <!-- Select User Pill -->
                                    <div class="pill-input-group">
                                        <select name="role" required>
                                            <option value="" disabled selected>Select User</option>
                                            <option value="student">Student</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="parent">Parent</option>
                                            <option value="admin">Administrator</option>
                                        </select>
                                    </div>

                                    <!-- Email Pill -->
                                    <div class="pill-input-group">
                                        <input type="email" name="email" id="email" required placeholder="Email">
                                    </div>

                                    <!-- Password Pill -->
                                    <div class="pill-input-group">
                                        <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required placeholder="Password">
                                    </div>

                                    <!-- Show Password Row -->
                                    <div class="options-row">
                                        <label class="show-password-label">
                                            <input type="checkbox" @change="showPassword = !showPassword" class="hidden">
                                            <span class="custom-checkbox"></span>
                                            <span>Show password</span>
                                        </label>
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

            <footer class="main-footer">
                <div class="footer-grid">
                    <!-- Column 1: Brand & Newsletter -->
                    <div class="footer-col brand-col">
                        <img src="{{ asset('assets/images/srms-logo.png') }}" class="footer-logo" alt="SRM Logo">
                        <div class="newsletter-box">
                            <input type="email" placeholder="Enter your email" class="newsletter-input">
                            <button class="newsletter-btn"><i class="fas fa-paper-plane"></i></button>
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
                        <p><i class="fas fa-location-dot"></i> 123 Academy Road, New York, NY</p>
                        <p><i class="fas fa-phone"></i> +1 (234) 567-890</p>
                        <p><i class="fas fa-envelope"></i> support@srms.academy</p>
                    </div>

                    <!-- Column 5: Social Media -->
                    <div class="footer-col social-col">
                        <h4>Follow Us</h4>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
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

