<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: true }"
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Startup India Progress Dashboard — Track and visualize startup growth across India">
    <title>{{ config('app.name', 'Startup India') }} — @yield('title', 'Dashboard')</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>

<body style="font-family:'Inter',sans-serif;" class="antialiased transition-colors duration-300">

<div class="flex h-screen overflow-hidden" style="background:var(--bg-base);">

    {{-- ═══════════════════════════════════ SIDEBAR ═══════════════════════════════════ --}}
    <aside
        :class="sidebarOpen ? 'w-64' : 'w-[72px]'"
        class="sid-wrap hidden lg:flex flex-col flex-shrink-0 animate-slide-in-left"
        style="overflow:hidden;">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-4 h-16 flex-shrink-0" style="border-bottom:1px solid var(--border);">
            <div class="sid-logo-mark">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#E8C547" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition:enter="transition-all duration-200"
                  x-transition:enter-start="opacity-0 -translate-x-2"
                  x-transition:enter-end="opacity-100 translate-x-0"
                  class="font-bold text-base whitespace-nowrap"
                  style="color:var(--text-primary);">
                Startup India
            </span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">

            <p x-show="sidebarOpen" class="sid-nav-label mb-2">Main</p>

            <a href="{{ route('dashboard') }}"
               class="sid-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">Dashboard</span>
            </a>

            <p x-show="sidebarOpen" class="sid-nav-label mt-5 mb-2">Analytics</p>

            <a href="{{ route('analytics.state-wise') }}"
               class="sid-link {{ request()->routeIs('analytics.state-wise') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">State Analytics</span>
            </a>

            <a href="{{ route('analytics.sector-wise') }}"
               class="sid-link {{ request()->routeIs('analytics.sector-wise') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">Sector Analytics</span>
            </a>

            <a href="{{ route('analytics.funding') }}"
               class="sid-link {{ request()->routeIs('analytics.funding') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">Funding</span>
            </a>

            <a href="{{ route('analytics.trends') }}"
               class="sid-link {{ request()->routeIs('analytics.trends') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">Trends</span>
            </a>

            <a href="{{ route('analytics.comparison') }}"
               class="sid-link {{ request()->routeIs('analytics.comparison') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">Compare</span>
            </a>

            <a href="{{ route('analytics.insights') }}"
               class="sid-link {{ request()->routeIs('analytics.insights') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">Insights</span>
            </a>

            @if(auth()->user()->isAdmin())
            <p x-show="sidebarOpen" class="sid-nav-label mt-5 mb-2">Admin</p>
            <a href="{{ route('admin.dashboard') }}"
               class="sid-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span x-show="sidebarOpen" class="truncate">Admin Panel</span>
            </a>
            @endif
        </nav>

        {{-- Collapse toggle --}}
        <div class="p-3" style="border-top:1px solid var(--border);">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl text-sm transition-all duration-200"
                    style="color:var(--text-muted);"
                    onmouseover="this.style.background='var(--border)'"
                    onmouseout="this.style.background='transparent'">
                <svg :class="sidebarOpen ? '' : 'rotate-180'"
                     class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
                <span x-show="sidebarOpen" class="text-xs font-medium">Collapse</span>
            </button>
        </div>
    </aside>

    {{-- ═══════════════════════════════ MAIN CONTENT ═══════════════════════════════ --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Top Header --}}
        <header class="topbar flex items-center justify-between px-5 lg:px-7 flex-shrink-0 z-10 animate-fade-in">
            {{-- Mobile hamburger --}}
            <button @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden topbar-btn mr-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Search bar --}}
            <div class="hidden md:flex items-center flex-1 max-w-xs relative">
                <svg class="absolute left-3 w-4 h-4 pointer-events-none" style="color:var(--text-muted);"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="global-search" placeholder="Search startups…"
                       class="topbar-search w-full">
            </div>

            {{-- Right actions --}}
            <div class="flex items-center gap-2 ml-auto">

                {{-- Export buttons --}}
                <div class="hidden sm:flex items-center gap-2">
                    <a href="{{ route('export.csv') }}"
                       class="topbar-export-btn chip-green">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        CSV
                    </a>
                    <a href="{{ route('export.pdf') }}"
                       class="topbar-export-btn chip-rose">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        PDF
                    </a>
                </div>

                {{-- Dark mode toggle --}}
                <button @click="darkMode = !darkMode" class="topbar-btn" id="dark-mode-toggle">
                    <svg x-show="!darkMode" class="w-4.5 h-4.5" style="color:#D97706;"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg x-show="darkMode" x-cloak class="w-4.5 h-4.5" style="color:var(--accent);"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                {{-- Notifications --}}
                <button class="topbar-btn relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="notif-dot"></span>
                </button>

                {{-- User dropdown --}}
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex items-center gap-2.5 px-2 py-1.5 rounded-xl transition-all duration-200"
                            onmouseover="this.style.background='var(--border)'"
                            onmouseout="this.style.background='transparent'">
                        <div class="topbar-avatar">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-700 leading-tight" style="color:var(--text-primary); font-weight:600;">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-[10px]" style="color:var(--text-muted);">
                                {{ ucfirst(auth()->user()->role) }}
                            </p>
                        </div>
                        <svg class="w-3.5 h-3.5 hidden sm:block" style="color:var(--text-muted);"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" @click.away="open = false" x-transition x-cloak
                         class="absolute right-0 mt-2 w-52 rounded-2xl shadow-2xl py-1 z-50"
                         style="background:var(--bg-card); border:1px solid var(--border);">
                        <div class="px-4 py-3" style="border-bottom:1px solid var(--border);">
                            <p class="text-sm font-semibold" style="color:var(--text-primary);">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs mt-0.5" style="color:var(--text-muted);">
                                {{ auth()->user()->email }}
                            </p>
                            <span class="chip chip-dark inline-block mt-1.5">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 px-4 py-2.5 text-sm transition-colors"
                           style="color:var(--text-primary);"
                           onmouseover="this.style.background='var(--bg-base)'"
                           onmouseout="this.style.background='transparent'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-left transition-colors"
                                    style="color:#EF4444;"
                                    onmouseover="this.style.background='var(--bg-base)'"
                                    onmouseout="this.style.background='transparent'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-5 lg:p-7">
            @if(session('success'))
            <div class="mb-5 p-4 rounded-2xl text-sm animate-fade-in-up"
                 style="background:#D1FAE5; border:1px solid #A7F3D0; color:#065F46;"
                 x-data="{ show: true }" x-show="show" x-transition>
                <div class="flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="ml-4 font-bold text-lg leading-none">&times;</button>
                </div>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-5 p-4 rounded-2xl text-sm animate-fade-in-up"
                 style="background:#FEE2E2; border:1px solid #FECACA; color:#991B1B;">
                {{ session('error') }}
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

@yield('scripts')
</body>
</html>
