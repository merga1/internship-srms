<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SRMS Admin') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/images/srms-logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Expletus+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Icons -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/admin.css'])
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body class="antialiased">
        <div class="admin-layout" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
            <!-- Mobile Sidebar Backdrop -->
            <div x-show="sidebarOpen"
                 x-transition.opacity
                 @click="sidebarOpen = false"
                 class="sidebar-backdrop"
                 style="display: none;"></div>

            <!-- Sidebar -->
            <aside class="admin-sidebar" :class="{ 'is-open': sidebarOpen }">
                <button type="button" @click="sidebarOpen = false" class="sidebar-close-btn" aria-label="Close navigation menu">
                    <i class="fas fa-times"></i>
                </button>
                <div class="flex flex-col min-h-full">
                    <div class="mb-8 text-center pt-2 lg:pt-0">
                        <img src="{{ asset('assets/images/srms-logo.png') }}" class="sidebar-logo mx-auto" alt="SRMS Logo">
                        <h2 class="text-lg font-bold tracking-wider text-white">ADMIN PORTAL</h2>
                    </div>

                    <nav class="flex-1 space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-th-large"></i> <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.teachers.index') }}" class="nav-item {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                            <i class="fas fa-chalkboard-teacher"></i> <span>Teachers</span>
                        </a>
                        <a href="{{ route('admin.students.index') }}" class="nav-item {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                            <i class="fas fa-user-graduate"></i> <span>Students</span>
                        </a>
                        <a href="{{ route('admin.parents.index') }}" class="nav-item {{ request()->routeIs('admin.parents.*') ? 'active' : '' }}">
                            <i class="fas fa-users-viewfinder"></i> <span>Parents</span>
                        </a>
                        <a href="{{ route('admin.subjects.index') }}" class="nav-item {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                            <i class="fas fa-book"></i> <span>Subjects</span>
                        </a>
                        <div class="pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider px-4">System</div>
                        <a href="#" class="nav-item">
                            <i class="fas fa-bell"></i> <span>Notices</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                            <i class="fas fa-cog"></i> <span>Settings</span>
                        </a>
                    </nav>

                    <div class="mt-auto pt-6 border-t border-white/10">
                        <div class="flex items-center gap-3 px-3 mb-4 min-w-0">
                            <div class="w-10 h-10 shrink-0 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-white overflow-hidden">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover" alt="{{ Auth::user()->name }}">
                                @else
                                    <i class="fas fa-user-shield"></i>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-300 capitalize">{{ Auth::user()->role }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-item w-full text-left bg-transparent border-none cursor-pointer">
                                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="admin-main">
                <!-- Top Header -->
                <header class="flex items-center justify-between gap-4 mb-6 lg:mb-10">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" @click="sidebarOpen = true" class="sidebar-menu-btn" aria-label="Open navigation menu">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div class="min-w-0">
                            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 truncate">Welcome Back, Admin!</h1>
                            <p class="text-xs sm:text-sm text-gray-500 mt-0.5 hidden sm:block">Here's what's happening in your academy today.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                        <div class="relative hidden lg:block">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 rounded-xl bg-white border border-gray-200 focus:outline-none focus:ring-2 focus:ring-accent/50 w-56 xl:w-64">
                        </div>
                        <button type="button" class="w-10 h-10 shrink-0 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-accent transition-colors" aria-label="Notifications">
                            <i class="fas fa-bell"></i>
                        </button>

                        <!-- Profile Dropdown -->
                        <div class="profile-dropdown" x-data="{ open: false }">
                            <button type="button" @click="open = !open" @click.away="open = false" class="profile-avatar overflow-hidden" aria-label="Profile menu">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover" alt="{{ Auth::user()->name }}">
                                @else
                                    <i class="fas fa-user"></i>
                                @endif
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="dropdown-menu" style="display: none;">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-bold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="p-2">
                                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                        <i class="fas fa-user-edit text-blue-500"></i> Edit Profile
                                    </a>
                                    <a href="#" class="dropdown-item">
                                        <i class="fas fa-shield-alt text-purple-500"></i> Security
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item logout w-full text-left">
                                            <i class="fas fa-sign-out-alt"></i> Sign Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                {{ $slot }}
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
