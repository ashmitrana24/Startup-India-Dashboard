@extends('layouts.app')
@section('title', 'AI Insights')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Intelligence Hub
            </p>
            <h1 class="welcome-greeting">
                Key Insights
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                High-level metrics and computed intelligence on ecosystem performance.
            </p>
        </div>
    </div>

    {{-- ═══════════════ BENTO GRID ═══════════════ --}}
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 animate-fade-in-up delay-75">
        
        {{-- ── 1. ACTIVE RATIO (Hero Card - Dark) ── --}}
        <div class="card p-8 lg:col-span-2 flex flex-col justify-between" style="background:#1A1A1A; border-color:#2C2C28;">
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-white/10">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-semibold text-white">Active Startup Ratio</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Ecosystem health</p>
                    </div>
                </div>
                <span class="chip chip-amber">Real-time</span>
            </div>
            
            <div class="flex items-end justify-between">
                <div>
                    <p class="text-5xl lg:text-6xl font-bold tracking-tight text-white mb-2">{{ $activeRatio }}<span class="text-3xl text-gray-400">%</span></p>
                    <p class="text-sm" style="color:var(--accent);">Startups currently operating</p>
                </div>
                
                {{-- Decorative mini-chart/visual --}}
                <div class="w-24 h-24 relative rounded-full border-8 border-[#2C2C28] flex items-center justify-center">
                    <div class="absolute inset-0 rounded-full border-8" 
                         style="border-color:var(--accent); border-top-color:transparent; border-right-color:transparent; transform: rotate(-45deg);"></div>
                    <svg class="w-6 h-6" style="color:var(--accent);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
        </div>

        {{-- ── 2. PEAK FUNDING YEAR ── --}}
        <div class="card p-6 lg:col-span-2 flex flex-col justify-between">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:var(--accent);">
                    <svg class="w-5 h-5" style="color:#1A1A1A;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Peak Funding Year</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Highest capital raised</p>
                </div>
            </div>
            <div>
                <p class="text-4xl font-bold tracking-tight mb-1" style="color:var(--text-primary);">{{ $peakYear->founded_year ?? 'N/A' }}</p>
                <div class="flex items-center gap-2 mt-3">
                    <span class="px-2.5 py-1 rounded-md text-xs font-bold" style="background:rgba(16, 185, 129, 0.15); color:#10B981;">
                        ₹{{ number_format(($peakYear->total ?? 0) / 10000000, 1) }}Cr
                    </span>
                    <span class="text-xs font-medium" style="color:var(--text-muted);">total deployed</span>
                </div>
            </div>
        </div>

        {{-- ── 3. FASTEST SECTOR ── --}}
        <div class="card p-6 lg:col-span-1 animate-fade-in-up delay-150">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4" style="background:var(--border);">
                <svg class="w-5 h-5" style="color:var(--text-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <h3 class="text-sm font-semibold mb-1" style="color:var(--text-primary);">Fastest Growing Sector</h3>
            <p class="text-xl font-bold mb-3 truncate" style="color:var(--text-primary);">{{ $fastestSector->name ?? 'N/A' }}</p>
            <p class="text-xs font-medium" style="color:var(--text-muted);">
                <span style="color:var(--text-primary); font-weight:700;">+{{ $fastestSector->startups_count ?? 0 }}</span> in last 2 yrs
            </p>
        </div>

        {{-- ── 4. TOP STATE ── --}}
        <div class="card p-6 lg:col-span-1 animate-fade-in-up delay-150">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4" style="background:var(--border);">
                <svg class="w-5 h-5" style="color:var(--text-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h3 class="text-sm font-semibold mb-1" style="color:var(--text-primary);">Top Performing State</h3>
            <p class="text-xl font-bold mb-3 truncate" style="color:var(--text-primary);">{{ $topState->name ?? 'N/A' }}</p>
            <p class="text-xs font-medium" style="color:var(--text-muted);">
                <span style="color:var(--text-primary); font-weight:700;">{{ $topState->startups_count ?? 0 }}</span> total startups
            </p>
        </div>

        {{-- ── 5. AVG FUNDING ── --}}
        <div class="card p-6 lg:col-span-1 animate-fade-in-up delay-150" style="background:#1A1A1A; border-color:#2C2C28;">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4 bg-white/10">
                <svg class="w-5 h-5" style="color:var(--accent);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-sm font-semibold mb-1 text-white">Average Funding</h3>
            <p class="text-xl font-bold mb-3" style="color:var(--accent);">₹{{ number_format($avgFunding / 100000, 1) }}L</p>
            <p class="text-xs font-medium text-gray-400">Per startup average</p>
        </div>

        {{-- ── 6. RICHEST SECTOR ── --}}
        <div class="card p-6 lg:col-span-1 animate-fade-in-up delay-150">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-4" style="background:var(--border);">
                <svg class="w-5 h-5" style="color:var(--text-primary);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <h3 class="text-sm font-semibold mb-1" style="color:var(--text-primary);">Highest Avg Funding</h3>
            <p class="text-xl font-bold mb-3 truncate" style="color:var(--text-primary);">{{ $richestSector->name ?? 'N/A' }}</p>
            <p class="text-xs font-medium" style="color:var(--text-muted);">
                <span style="color:var(--text-primary); font-weight:700;">₹{{ number_format(($richestSector->avg_funding ?? 0) / 100000, 1) }}L</span> average
            </p>
        </div>

    </div>
</div>
@endsection
