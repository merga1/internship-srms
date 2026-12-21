<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Access Denied - {{ config('app.name', 'SRMS') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/images/srms-logo.png') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased min-h-screen flex items-center justify-center bg-slate-100 p-4">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200 p-8 text-center space-y-5">
            <img src="{{ asset('assets/images/srms-logo.png') }}" alt="SRMS Logo" class="h-14 w-auto mx-auto object-contain">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-red-50 text-red-600 font-black text-xl">
                403
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Access Denied</h1>
                <p class="text-sm text-slate-500 mt-2">
                    {{ $exception->getMessage() ?: 'You do not have permission to access this page.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                @auth
                    @php $target = auth()->user()->dashboardRouteName(); @endphp
                    @if($target)
                        <a href="{{ route($target) }}" class="px-5 py-2.5 rounded-xl bg-[#2C387E] text-white text-sm font-bold hover:brightness-110 transition">
                            Go to My Dashboard
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition">
                            Sign Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-[#2C387E] text-white text-sm font-bold hover:brightness-110 transition">
                        Back to Login
                    </a>
                @endauth
            </div>
        </div>
    </body>
</html>
