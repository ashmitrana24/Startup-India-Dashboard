@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Management Console
            </p>
            <h1 class="welcome-greeting">
                Admin Panel
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                Oversee databases, import statistics, and control records.
            </p>
        </div>
    </div>

    {{-- ═══════════════ BENTO STAT CARDS ═══════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 animate-fade-in-up delay-100">
        <!-- Startups Card -->
        <div class="card p-6 flex flex-col justify-between relative group overflow-hidden">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Total Startups</p>
                    <h3 class="text-3xl font-extrabold mt-2 tracking-tight" style="color:var(--text-primary);">
                        {{ number_format($totalStartups) }}
                    </h3>
                </div>
                <div class="p-2.5 rounded-xl bg-indigo-500/10 text-indigo-500 dark:text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <a href="{{ route('admin.startups.index') }}" class="text-xs font-bold uppercase tracking-wider hover:opacity-80 transition-opacity" style="color:var(--accent);">
                    Manage Database &rarr;
                </a>
            </div>
        </div>

        <!-- Sectors Card -->
        <div class="card p-6 flex flex-col justify-between relative group overflow-hidden">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Active Sectors</p>
                    <h3 class="text-3xl font-extrabold mt-2 tracking-tight" style="color:var(--text-primary);">
                        {{ number_format($totalSectors) }}
                    </h3>
                </div>
                <div class="p-2.5 rounded-xl bg-emerald-500/10 text-emerald-500 dark:text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <a href="{{ route('admin.sectors.index') }}" class="text-xs font-bold uppercase tracking-wider hover:opacity-80 transition-opacity" style="color:var(--accent);">
                    Manage Sectors &rarr;
                </a>
            </div>
        </div>

        <!-- States Card -->
        <div class="card p-6 flex flex-col justify-between relative group overflow-hidden">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Registered States</p>
                    <h3 class="text-3xl font-extrabold mt-2 tracking-tight" style="color:var(--text-primary);">
                        {{ number_format($totalStates) }}
                    </h3>
                </div>
                <div class="p-2.5 rounded-xl bg-amber-500/10 text-amber-500 dark:text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <a href="{{ route('admin.states.index') }}" class="text-xs font-bold uppercase tracking-wider hover:opacity-80 transition-opacity" style="color:var(--accent);">
                    Manage States &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- ═══════════════ QUICK ACTION STRIP ═══════════════ --}}
    <div class="flex flex-wrap gap-3 animate-fade-in-up delay-150">
        <a href="{{ route('admin.startups.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-gray-900 to-gray-800 dark:from-white dark:to-gray-100 text-white dark:text-gray-900 rounded-xl text-sm font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
            </svg>
            Add New Startup
        </a>
        <a href="{{ route('admin.upload') }}" class="px-5 py-2.5 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-xl text-sm font-semibold hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-all flex items-center gap-2" style="color:var(--text-primary); border-color:var(--border);">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
            </svg>
            Import CSV Data
        </a>
    </div>

    {{-- ═══════════════ RECENT DATABASE ENTRIES ═══════════════ --}}
    <div class="card animate-fade-in-up delay-200">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-slate-800 flex justify-between items-center bg-gray-50/50 dark:bg-slate-800/20" style="border-color:var(--border);">
            <div>
                <h3 class="font-bold text-base" style="color:var(--text-primary);">Recent Database Entries</h3>
                <p class="text-xs text-gray-400 dark:text-slate-500 mt-0.5">The latest startups added to the directory.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50/40 dark:bg-slate-800/40 border-b border-gray-100 dark:border-slate-800 text-left" style="border-color:var(--border);">
                        <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500">Startup Name</th>
                        <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500">Sector</th>
                        <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500">State</th>
                        <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-800" style="border-color:var(--border);">
                    @foreach($recentStartups as $s)
                    <tr class="hover:bg-gray-50/40 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4 flex items-center gap-3 font-semibold" style="color:var(--text-primary);">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-xs uppercase"
                                 style="background:var(--border); color:var(--accent);">
                                {{ substr($s->name, 0, 1) }}
                            </div>
                            <span>{{ $s->name }}</span>
                        </td>
                        <td class="px-6 py-4 font-medium" style="color:var(--text-muted);">{{ $s->sector->name }}</td>
                        <td class="px-6 py-4 font-medium" style="color:var(--text-muted);">{{ $s->state->name }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.startups.edit', $s) }}" class="text-xs font-bold uppercase tracking-wider hover:opacity-80 transition-opacity" style="color:var(--accent);">
                                Edit
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
