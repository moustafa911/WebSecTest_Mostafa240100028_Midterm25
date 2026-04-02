<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'WebSecTest') }} — @yield('title', 'Library')</title>
    <meta name="description" content="@yield('meta_description', 'WebSecTest — Secure Online Library Management System')">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            50:  '#f0f5ff',
                            100: '#e0eaff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%); }
        .glass { background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.15); }
        .card-hover { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 20px 40px rgba(99,102,241,0.15); }
        .btn-primary { background: linear-gradient(135deg, #6366f1, #4f46e5); transition: all 0.2s ease; }
        .btn-primary:hover { background: linear-gradient(135deg, #4f46e5, #4338ca); transform: translateY(-1px); box-shadow: 0 8px 20px rgba(99,102,241,0.4); }
        .sidebar-link { transition: all 0.15s ease; }
        .sidebar-link:hover { background: rgba(99,102,241,0.1); padding-left: 1.25rem; }
        .sidebar-link.active { background: rgba(99,102,241,0.15); border-left: 3px solid #6366f1; }
    </style>
</head>

<body class="bg-gray-950 text-gray-100 min-h-screen" x-data="{ sidebarOpen: false }">

{{-- ══════ TOP NAVIGATION BAR ══════ --}}
<nav class="gradient-bg border-b border-indigo-800/40 sticky top-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-indigo-200 hover:text-white p-2 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center group-hover:bg-indigo-400 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <span class="font-bold text-xl text-white tracking-tight">WebSecTest Library</span>
                </a>
            </div>

            {{-- Nav Links --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('catalogue') }}" class="px-4 py-2 text-indigo-200 hover:text-white hover:bg-indigo-700/50 rounded-lg text-sm font-medium transition-all">
                    Catalogue
                </a>
                @auth
                    @if(auth()->user()->hasAnyRole(['admin','librarian']))
                        <a href="{{ route('books.index') }}" class="px-4 py-2 text-indigo-200 hover:text-white hover:bg-indigo-700/50 rounded-lg text-sm font-medium transition-all">
                            Manage Books
                        </a>
                        <a href="{{ route('members.index') }}" class="px-4 py-2 text-indigo-200 hover:text-white hover:bg-indigo-700/50 rounded-lg text-sm font-medium transition-all">
                            Members
                        </a>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-indigo-200 hover:text-white hover:bg-indigo-700/50 rounded-lg text-sm font-medium transition-all">
                            Admin
                        </a>
                        <a href="{{ route('admin.roles') }}" class="px-4 py-2 text-indigo-200 hover:text-white hover:bg-indigo-700/50 rounded-lg text-sm font-medium transition-all">
                            Roles
                        </a>
                    @endif
                    @if(auth()->user()->hasRole('member'))
                        <a href="{{ route('borrows.history') }}" class="px-4 py-2 text-indigo-200 hover:text-white hover:bg-indigo-700/50 rounded-lg text-sm font-medium transition-all">
                            My Borrows
                        </a>
                        <a href="{{ route('member.profile') }}" class="px-4 py-2 text-indigo-200 hover:text-white hover:bg-indigo-700/50 rounded-lg text-sm font-medium transition-all">
                            My Profile
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Right side: user menu --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- User Menu --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 px-3 py-2 bg-indigo-700/40 hover:bg-indigo-600/50 rounded-lg text-sm font-medium transition-all">
                            <div class="w-7 h-7 bg-indigo-500 rounded-full flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden sm:block text-indigo-100">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="open" x-cloak @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-2 w-52 bg-gray-900 border border-gray-700 rounded-xl shadow-2xl py-1 z-50">
                            <div class="px-4 py-2 border-b border-gray-700">
                                <p class="text-xs text-gray-400">Signed in as</p>
                                <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->email }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 bg-indigo-900 text-indigo-300 text-xs rounded-full">
                                    {{ ucfirst(auth()->user()->role?->name ?? 'No Role') }}
                                </span>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                Profile Settings
                            </a>
                            @if(auth()->user()->hasRole('member'))
                                <a href="{{ route('member.profile') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-300 hover:bg-gray-800 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    My Library
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-400 hover:bg-red-900/30 hover:text-red-300 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-indigo-200 hover:text-white text-sm font-medium transition-colors">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-primary px-4 py-2 text-white text-sm font-semibold rounded-lg shadow">Join Library</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- ══════ MOBILE SIDEBAR ══════ --}}
<div x-show="sidebarOpen" x-cloak @click.away="sidebarOpen = false"
     class="lg:hidden fixed inset-0 z-40 bg-black/50">
    <div class="w-64 bg-gray-900 h-full p-4 overflow-y-auto">
        <div class="space-y-2">
            <a href="{{ route('catalogue') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg text-sm">Catalogue</a>
            @auth
                @if(auth()->user()->hasAnyRole(['admin','librarian']))
                    <a href="{{ route('books.index') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg text-sm">Manage Books</a>
                    <a href="{{ route('members.index') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg text-sm">Members</a>
                @endif
                @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg text-sm">Admin Dashboard</a>
                    <a href="{{ route('admin.roles') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg text-sm">Roles & Permissions</a>
                @endif
                @if(auth()->user()->hasRole('member'))
                    <a href="{{ route('borrows.history') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg text-sm">My Borrows</a>
                    <a href="{{ route('member.profile') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-800 rounded-lg text-sm">My Profile</a>
                @endif
            @endauth
        </div>
    </div>
</div>

{{-- ══════ FLASH MESSAGES ══════ --}}
@if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="flex items-center gap-3 bg-emerald-900/50 border border-emerald-700 text-emerald-300 px-4 py-3 rounded-xl shadow">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-200"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
    </div>
@endif

@if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="flex items-center gap-3 bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-xl shadow">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ session('error') }}</span>
            <button @click="show = false" class="ml-auto text-red-400 hover:text-red-200"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
    </div>
@endif

{{-- ══════ MAIN CONTENT ══════ --}}
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @yield('content')
</main>

{{-- ══════ FOOTER ══════ --}}
<footer class="border-t border-gray-800 mt-16 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between text-sm text-gray-500">
        <span>&copy; {{ date('Y') }} WebSecTest Library. Elsewedy University.</span>
        <span class="flex items-center gap-1.5">
            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
            Secure &amp; Encrypted
        </span>
    </div>
</footer>

</body>
</html>
