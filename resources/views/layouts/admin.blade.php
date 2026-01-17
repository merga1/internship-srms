<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel Admin') }}</title>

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
        <div class="admin-layout">
            <!-- Sidebar -->
            <aside class="admin-sidebar">
                <div class="flex flex-col h-full">
                    <div class="mb-10 text-center">
                        <img src="{{ asset('assets/images/srms-logo.png') }}" class="sidebar-logo mx-auto" alt="Logo">
                        <h2 class="text-xl font-bold mt-4 tracking-wider">ADMIN PORTAL</h2>
                    </div>

                    <nav class="flex-1 space-y-2">
                        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                        <a href="{{ route('admin.teachers.index') }}" class="nav-item {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                            <i class="fas fa-chalkboard-teacher"></i> Teachers
                        </a>
                        <a href="{{ route('admin.students.index') }}" class="nav-item {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                            <i class="fas fa-user-graduate"></i> Students
                        </a>
                        <a href="{{ route('admin.parents.index') }}" class="nav-item {{ request()->routeIs('admin.parents.*') ? 'active' : '' }}">
                            <i class="fas fa-users-viewfinder"></i> Parents
                        </a>
                        <a href="{{ route('admin.subjects.index') }}" class="nav-item {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                            <i class="fas fa-book"></i> Subjects
                        </a>
                        <div class="pt-4 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider px-4">System</div>
                        <a href="#" class="nav-item">
                            <i class="fas fa-bell"></i> Notices
                        </a>
                        <a href="#" class="nav-item">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </nav>

                    <div class="mt-auto pt-6 border-t border-white/10">
                        <div class="flex items-center gap-3 px-4 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-accent/20 border border-white/20 flex items-center justify-center text-accent overflow-hidden">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-user-shield"></i>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-bold truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400 capitalize">{{ Auth::user()->role }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-item w-full text-left bg-transparent border-none cursor-pointer">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="admin-main">
                <!-- Top Header -->
                <header class="flex justify-between items-center mb-10">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Welcome Back, Admin!</h1>
                        <p class="text-gray-500 mt-1">Here's what's happening in your academy today.</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 rounded-xl bg-white border border-gray-200 focus:outline-none focus:ring-2 focus:ring-accent/50 w-64">
                        </div>
                        <button class="w-10 h-10 rounded-xl bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-accent transition-colors">
                            <i class="fas fa-bell"></i>
                        </button>

                        <!-- Profile Dropdown -->
                        <div class="profile-dropdown" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="profile-avatar overflow-hidden">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover">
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
                                <div class="px-4 py-3 border-b border-gray-50">
                                    <p class="text-sm font-bold text-gray-800">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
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
