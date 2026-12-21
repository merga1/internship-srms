@props([
    'theme' => 'admin',
    'pageTitle' => null,
    'portalTitle' => 'PORTAL',
    'portalSubtitle' => null,
    'greeting' => null,
    'subheading' => null,
    'navItems' => [],
    'userIcon' => 'fa-user',
    'showSearch' => false,
    'notificationsHref' => null,
    'notificationsDot' => false,
    'actionHref' => null,
    'actionLabel' => null,
    'actionIcon' => 'fa-plus',
    'showSecurityLink' => false,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $pageTitle ?: config('app.name', 'SRMS') . ' - ' . ucfirst($theme) . ' Portal' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/images/srms-logo.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Expletus+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Icons -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/portal.css'])
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body class="antialiased">
        <div class="srms-shell"
             data-theme="{{ $theme }}"
             x-data="{ sidebarOpen: false }"
             x-effect="document.body.classList.toggle('overflow-hidden', sidebarOpen)"
             @keydown.escape.window="sidebarOpen = false">

            <!-- Mobile Drawer Backdrop -->
            <div x-show="sidebarOpen"
                 x-transition.opacity
                 @click="sidebarOpen = false"
                 class="srms-backdrop"
                 style="display: none;"></div>

            <!-- Shared Sidebar / Off-Canvas Drawer -->
            <aside class="srms-sidebar" :class="{ 'is-open': sidebarOpen }" aria-label="Sidebar navigation">
                <button type="button" @click="sidebarOpen = false" class="srms-sidebar-close" aria-label="Close navigation menu">
                    <i class="fas fa-times"></i>
                </button>

                <div class="flex flex-col min-h-full">
                    <div class="mb-7 text-center pt-2 lg:pt-0">
                        <a href="{{ route('dashboard') }}" class="inline-block">
                            <img src="{{ asset('assets/images/srms-logo.png') }}" class="srms-sidebar-logo mx-auto" alt="SRMS Logo">
                        </a>
                        <h2 class="text-base font-bold tracking-wider !text-white">{{ $portalTitle }}</h2>
                        @if($portalSubtitle)
                            <p class="text-[11px] text-white/60 mt-1">{{ $portalSubtitle }}</p>
                        @endif
                    </div>

                    <nav class="flex-1">
                        @foreach($navItems as $item)
                            @if(!empty($item['section']))
                                <div class="pt-4 pb-2 text-[11px] font-semibold text-white/45 uppercase tracking-wider px-3">
                                    {{ $item['section'] }}
                                </div>
                            @else
                                <a href="{{ $item['href'] }}"
                                   @click="sidebarOpen = false"
                                   class="srms-nav-link {{ !empty($item['active']) ? 'active' : '' }}">
                                    <i class="fas {{ $item['icon'] }}"></i>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    @if(isset($item['badge']) && $item['badge'] !== null)
                                        <span class="ml-auto text-[10px] font-bold px-2 py-0.5 rounded-full bg-white/20 text-white">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endif
                        @endforeach
                    </nav>

                    <div class="mt-auto pt-5 border-t border-white/10">
                        <div class="flex items-center gap-3 px-2 mb-3 min-w-0">
                            <div class="w-10 h-10 shrink-0 rounded-xl bg-white/12 border border-white/20 flex items-center justify-center text-white overflow-hidden">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover" alt="{{ Auth::user()->name }}">
                                @else
                                    <i class="fas {{ $userIcon }}"></i>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-white/60 capitalize">{{ Auth::user()->role }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="srms-nav-link">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- Main Column -->
            <div class="srms-main">
                <!-- Sticky Frosted Topbar -->
                <header class="srms-topbar">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" @click="sidebarOpen = true" class="srms-menu-btn" aria-label="Open navigation menu">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div class="min-w-0">
                            <h1 class="text-base sm:text-xl lg:text-2xl font-bold text-slate-800 truncate leading-tight">
                                {{ $greeting ?: 'Welcome, ' . explode(' ', Auth::user()->name)[0] . '!' }}
                            </h1>
                            @if($subheading)
                                <p class="text-xs text-slate-500 hidden sm:block truncate">{{ $subheading }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        @if($showSearch)
                            <div class="relative hidden lg:block">
                                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                <input type="text" placeholder="Search..." aria-label="Search"
                                       class="pl-9 pr-4 py-2 rounded-xl bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#2C387E]/30 w-52 xl:w-64">
                            </div>
                        @endif

                        @if($actionHref && $actionLabel)
                            <a href="{{ $actionHref }}" class="hidden sm:inline-flex srms-cta-btn">
                                <i class="fas {{ $actionIcon }}"></i>
                                <span>{{ $actionLabel }}</span>
                            </a>
                        @endif

                        @if($notificationsHref)
                            <a href="{{ $notificationsHref }}" class="srms-icon-btn" aria-label="Notifications">
                                <i class="fas fa-bell"></i>
                                @if($notificationsDot)
                                    <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                                @endif
                            </a>
                        @endif

                        <!-- Profile Dropdown -->
                        <div class="relative shrink-0" x-data="{ open: false }">
                            <button type="button" @click="open = !open" @click.away="open = false" class="srms-avatar-btn" aria-label="Profile menu">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="w-full h-full object-cover" alt="{{ Auth::user()->name }}">
                                @else
                                    <i class="fas fa-user"></i>
                                @endif
                            </button>

                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="srms-dropdown" style="display: none;">
                                <div class="px-3 py-2.5 border-b border-slate-100">
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <div class="p-1.5">
                                    <a href="{{ route('profile.edit') }}" class="srms-dropdown-link">
                                        <i class="fas fa-user-edit text-blue-500"></i> Edit Profile
                                    </a>
                                    @if($showSecurityLink)
                                        <a href="{{ route('profile.edit') }}" class="srms-dropdown-link">
                                            <i class="fas fa-shield-alt text-purple-500"></i> Security
                                        </a>
                                    @endif
                                    <div class="h-px bg-slate-100 my-1.5 mx-2"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="srms-dropdown-link danger">
                                            <i class="fas fa-sign-out-alt"></i> Sign Out
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Body -->
                <main class="srms-content">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
