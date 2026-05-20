<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))"
      :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Startup India') }} — Portal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body style="font-family:'Inter',sans-serif;" class="antialiased transition-colors duration-300">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden" style="background:var(--bg-base);">
            
            {{-- Background decorative glows --}}
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] rounded-full bg-gradient-to-tr from-amber-500/10 to-transparent blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] rounded-full bg-gradient-to-br from-indigo-500/10 to-transparent blur-3xl pointer-events-none"></div>

            {{-- Header/Logo --}}
            <div class="animate-fade-in-up">
                <a href="/" class="flex flex-col items-center gap-2">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center font-bold text-lg uppercase shadow-md"
                         style="background:var(--bg-card); border:1px solid var(--border); color:var(--accent);">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <span class="font-extrabold text-lg tracking-tight" style="color:var(--text-primary);">
                        Startup India
                    </span>
                </a>
            </div>

            {{-- Form wrapper card --}}
            <div class="w-full sm:max-w-md mt-6 px-8 py-8 card animate-fade-in-up delay-75 shadow-xl relative z-10">
                {{ $slot }}
            </div>

            {{-- Theme toggle --}}
            <div class="absolute top-4 right-4 animate-fade-in delay-200">
                <button @click="darkMode = !darkMode" class="p-2.5 rounded-xl border hover:bg-gray-50 dark:hover:bg-slate-800/40 transition-colors" style="border-color:var(--border); color:var(--text-muted);">
                    <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M9.99 5.005a7 7 0 103.4 3.4M9.99 5.005a7 7 0 003.4 3.4"/></svg>
                    <svg x-show="darkMode" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M12 21a9 9 0 110-18 9 9 0 010 18z"/></svg>
                </button>
            </div>
        </div>
    </body>
</html>
