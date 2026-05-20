@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Startup India
            </p>
            <h1 class="welcome-greeting">
                Welcome in, {{ explode(' ', auth()->user()->name)[0] }} 👋
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                Here's what's happening across India's startup ecosystem today.
            </p>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <div class="flex items-center gap-2 px-4 py-2.5 rounded-2xl text-sm font-medium"
                 style="background:var(--bg-card); border:1px solid var(--border); color:var(--text-muted);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ now()->format('d M Y') }}
            </div>
            <div class="flex items-center gap-1.5 px-3 py-2.5 rounded-2xl text-xs font-semibold"
                 style="background:#1A1A1A; color:var(--accent);">
                <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                Live
            </div>
        </div>
    </div>

    {{-- ═══════════════ HERO STATS ROW ═══════════════ --}}
    {{-- Large numbered stats like Crextio: "78 Employees · 56 Hirings · 203 Projects" --}}
    <div class="card p-6 animate-fade-in-up delay-75">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-0 divide-x" style="divide-color:var(--border);">

            {{-- Total Startups --}}
            <div class="flex flex-col items-center justify-center px-6 py-3 gap-1">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-xs font-semibold uppercase tracking-wide" style="color:var(--text-muted);">Startups</span>
                </div>
                <p class="stat-hero-num animate-count-up delay-100" id="stat-total">
                    {{ number_format($totalStartups) }}
                </p>
                <p class="text-xs font-medium" style="color:var(--text-muted);">Registered</p>
            </div>

            {{-- Total Funding --}}
            <div class="flex flex-col items-center justify-center px-6 py-3 gap-1">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-xs font-semibold uppercase tracking-wide" style="color:var(--text-muted);">Funding</span>
                </div>
                <p class="stat-hero-num animate-count-up delay-150 flex items-end justify-center whitespace-nowrap">
                    <span class="leading-none">₹{{ number_format($totalFunding / 100000000000, 2) }}</span><span class="text-base md:text-lg lg:text-xl font-bold ml-1.5 leading-none" style="color:var(--accent);">Lakh Cr</span>
                </p>
                <p class="text-xs font-medium" style="color:var(--text-muted);">Total Raised</p>
            </div>

            {{-- Jobs Created --}}
            <div class="flex flex-col items-center justify-center px-6 py-3 gap-1">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="text-xs font-semibold uppercase tracking-wide" style="color:var(--text-muted);">Jobs Created</span>
                </div>
                <p class="stat-hero-num animate-count-up delay-200">
                    {{ number_format($jobsCreated) }}
                </p>
                <p class="text-xs font-medium" style="color:var(--text-muted);">Verified Employment</p>
            </div>

            {{-- YoY Growth --}}
            <div class="flex flex-col items-center justify-center px-6 py-3 gap-1">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span class="text-xs font-semibold uppercase tracking-wide" style="color:var(--text-muted);">Growth</span>
                </div>
                <p class="stat-hero-num animate-count-up delay-250"
                   style="color:{{ $growthPercentage >= 0 ? '#059669' : '#DC2626' }}">
                    {{ $growthPercentage }}%
                </p>
                <p class="text-xs font-medium" style="color:var(--text-muted);">YoY Rate</p>
            </div>
        </div>
    </div>

    {{-- ═══════════════ BENTO GRID ROW 1 ═══════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 animate-fade-in-up delay-150">

        {{-- ── Sector Funding Chart (2/3 width) ── --}}
        <div class="card p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-base font-700 font-semibold" style="color:var(--text-primary);">
                        Most Profitable Sectors
                    </h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">
                        Top 10 by total funding & YoY growth
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="chip chip-dark">Top 3</span>
                    <span class="chip chip-slate">Other 7</span>
                </div>
            </div>
            <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
                <div class="xl:col-span-3" style="height:340px;">
                    <canvas id="topSectorsChart"></canvas>
                </div>
                {{-- Sector list --}}
                <div class="xl:col-span-2 overflow-y-auto space-y-1.5" style="max-height:340px;">
                    <p class="sid-nav-label mb-3">Sector Rankings</p>
                    @foreach($topSectors as $index => $sector)
                    <div class="flex items-center justify-between p-3 rounded-2xl transition-all duration-200 group"
                         style="background:var(--bg-base);"
                         onmouseover="this.style.background='var(--border)'"
                         onmouseout="this.style.background='var(--bg-base)'">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
                                  style="{{ $index < 3 ? 'background:#1A1A1A; color:var(--accent);' : 'background:var(--border); color:var(--text-muted);' }}">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-sm font-medium truncate" style="color:var(--text-primary); max-width:100px;">
                                {{ $sector->name }}
                            </span>
                        </div>
                        <span class="text-xs font-bold flex-shrink-0"
                              style="color:{{ $sector->growth_rate >= 0 ? '#059669' : '#DC2626' }}">
                            {{ $sector->growth_rate >= 0 ? '↑' : '↓' }}{{ abs($sector->growth_rate) }}%
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── Startup Status Donut (1/3 width) ── --}}
        <div class="card p-6 flex flex-col">
            <div class="mb-5">
                <h3 class="text-base font-semibold" style="color:var(--text-primary);">Startup Status</h3>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Operational health overview</p>
            </div>

            {{-- Donut chart --}}
            <div class="flex-1 flex items-center justify-center" style="min-height:200px; position:relative;">
                <canvas id="statusPieChart"></canvas>
                {{-- Center label --}}
                <div style="position:absolute; text-align:center; pointer-events:none;">
                    <p class="text-2xl font-800 font-bold" style="color:var(--text-primary); line-height:1;">
                        {{ number_format(($activeStartups / max($totalStartups,1)) * 100, 0) }}%
                    </p>
                    <p class="text-[10px] font-semibold uppercase tracking-wide mt-0.5" style="color:var(--text-muted);">Active</p>
                </div>
            </div>

            {{-- Status legend pills --}}
            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="flex flex-col gap-1 p-3 rounded-2xl" style="background:var(--bg-base);">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full" style="background:#1A1A1A;"></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider" style="color:var(--text-muted);">Active</span>
                    </div>
                    <p class="text-xl font-bold" style="color:var(--text-primary);">{{ number_format($activeStartups) }}</p>
                </div>
                <div class="flex flex-col gap-1 p-3 rounded-2xl" style="background:var(--bg-base);">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full" style="background:#D4D0C4;"></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider" style="color:var(--text-muted);">Inactive</span>
                    </div>
                    <p class="text-xl font-bold" style="color:var(--text-primary);">{{ number_format($inactiveStartups) }}</p>
                </div>
            </div>

            {{-- Progress bar --}}
            <div class="mt-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-medium" style="color:var(--text-muted);">Active Ratio</span>
                    <span class="text-xs font-bold" style="color:var(--text-primary);">
                        {{ number_format(($activeStartups / max($totalStartups,1)) * 100, 1) }}%
                    </span>
                </div>
                <div class="progress-bar-track">
                    <div class="progress-bar-fill"
                         style="width:{{ ($activeStartups / max($totalStartups,1)) * 100 }}%;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ BENTO GRID ROW 2 ═══════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 animate-fade-in-up delay-200">

        {{-- ── Regional Distribution Chart (2/3) ── --}}
        <div class="card p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Regional Distribution</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Startup density across top 5 states</p>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full" style="background:#1A1A1A;"></span>
                    <span class="text-xs font-medium" style="color:var(--text-muted);">Startups count</span>
                </div>
            </div>
            <div style="height:310px;">
                <canvas id="topStatesChart"></canvas>
            </div>
        </div>

        {{-- ── Sector mini-stats panel (1/3) ── --}}
        <div class="card p-6 flex flex-col gap-4">
            <div>
                <h3 class="text-base font-semibold" style="color:var(--text-primary);">Quick Metrics</h3>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Key performance indicators</p>
            </div>

            {{-- KPI rows --}}
            <div class="space-y-3 flex-1">
                {{-- Avg funding per startup --}}
                <div class="p-4 rounded-2xl" style="background:var(--bg-base);">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold" style="color:var(--text-muted);">Avg Funding / Startup</span>
                        <span class="chip chip-amber">₹Cr</span>
                    </div>
                    <p class="text-xl font-bold" style="color:var(--text-primary);">
                        ₹{{ number_format($totalFunding / max($totalStartups,1) / 10000000, 2) }}Cr
                    </p>
                    <div class="progress-bar-track mt-2">
                        <div class="progress-bar-fill accent" style="width:62%;"></div>
                    </div>
                </div>

                {{-- Active ratio --}}
                <div class="p-4 rounded-2xl" style="background:var(--bg-base);">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold" style="color:var(--text-muted);">YoY Growth Rate</span>
                        <span class="chip {{ $growthPercentage >= 0 ? 'chip-green' : 'chip-rose' }}">
                            {{ $growthPercentage >= 0 ? '↑' : '↓' }} {{ abs($growthPercentage) }}%
                        </span>
                    </div>
                    <p class="text-xl font-bold" style="color:{{ $growthPercentage >= 0 ? '#059669' : '#DC2626' }}">
                        {{ $growthPercentage }}%
                    </p>
                    <div class="progress-bar-track mt-2">
                        <div class="progress-bar-fill {{ $growthPercentage >= 0 ? 'accent' : '' }}"
                             style="width:{{ min(abs($growthPercentage), 100) }}%; {{ $growthPercentage < 0 ? 'background:#EF4444;' : '' }}">
                        </div>
                    </div>
                </div>

                {{-- Top sector highlight --}}
                @if($topSectors->count() > 0)
                <div class="p-4 rounded-2xl" style="background:#1A1A1A;">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background:var(--accent);">
                            <svg class="w-3.5 h-3.5" style="color:#1A1A1A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 3l14 9-14 9V3z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold" style="color:#9A9990;">#1 Sector</span>
                    </div>
                    <p class="text-sm font-bold" style="color:#F0EFE9;">{{ $topSectors->first()->name }}</p>
                    <p class="text-xs mt-0.5" style="color:var(--accent);">
                        ₹{{ number_format($topSectors->first()->startups_sum_funding_amount / 100000000000, 2) }} L Cr total
                    </p>
                </div>
                @endif

                {{-- Date / time stamp --}}
                <div class="p-4 rounded-2xl flex items-center gap-3" style="background:var(--bg-base);">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background:var(--accent);">
                        <svg class="w-4 h-4" style="color:#1A1A1A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold" style="color:var(--text-muted);">Last Updated</p>
                        <p class="text-sm font-bold" style="color:var(--text-primary);">{{ now()->format('h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ RECENT STARTUPS & NEWS ROW ═══════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 animate-fade-in-up delay-300">
        {{-- Recent Startups Table (2/3 width) --}}
        <div class="card flex flex-col lg:col-span-2" style="overflow:hidden;">
            <div class="flex items-center justify-between px-6 py-5" style="border-bottom:1px solid var(--border);">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Recent Startups</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Latest registered startups on the platform</p>
                </div>
                <a href="{{ route('analytics.state-wise') }}"
                   class="flex items-center gap-1.5 text-xs font-semibold transition-all duration-200 px-3 py-2 rounded-xl"
                   style="color:var(--text-primary); background:var(--bg-base);"
                   onmouseover="this.style.background='var(--border)'"
                   onmouseout="this.style.background='var(--bg-base)'">
                    View all
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full data-table">
                    <thead>
                        <tr>
                            <th class="text-left">Startup</th>
                            <th class="text-left">Sector</th>
                            <th class="text-left">State</th>
                            <th class="text-left">Funding</th>
                            <th class="text-left">Founded</th>
                            <th class="text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentStartups as $startup)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
                                         style="background:var(--bg-base); color:var(--text-primary); border:1px solid var(--border);">
                                        {{ strtoupper(substr($startup->name, 0, 2)) }}
                                    </div>
                                    <span class="font-semibold text-sm" style="color:var(--text-primary);">
                                        {{ $startup->name }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="chip chip-amber">{{ $startup->sector->name }}</span>
                            </td>
                            <td class="text-sm" style="color:var(--text-muted);">
                                {{ $startup->state->name }}
                            </td>
                            <td>
                                <span class="text-sm font-bold" style="color:#059669;">
                                    ₹{{ number_format($startup->funding_amount / 100000, 1) }}L
                                </span>
                            </td>
                            <td class="text-sm" style="color:var(--text-muted);">{{ $startup->founded_year }}</td>
                            <td>
                                @if($startup->status === 'active')
                                    <span class="chip chip-green">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current mr-1 animate-pulse"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="chip chip-slate">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ecosystem News (1/3 width) --}}
        <div class="card p-6 flex flex-col">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Ecosystem News</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Latest verified government & industry updates</p>
                </div>
                <span class="chip chip-slate animate-pulse">Live</span>
            </div>

            <div class="flex-1 overflow-y-auto space-y-3 pr-1" style="max-height: 380px;">
                @forelse($recentNews as $news)
                <a href="{{ $news->link }}" target="_blank" class="block p-3 rounded-2xl transition-all duration-200 group"
                   style="background:var(--bg-base); border: 1px solid var(--border);"
                   onmouseover="this.style.background='var(--border)'"
                   onmouseout="this.style.background='var(--bg-base)'">
                    <p class="text-xs font-semibold uppercase tracking-wide mb-1" style="color:var(--accent);">
                        {{ $news->source }}
                    </p>
                    <h4 class="text-sm font-semibold leading-snug group-hover:underline" style="color:var(--text-primary); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $news->title }}
                    </h4>
                    <p class="text-[10px] mt-2 flex items-center justify-between" style="color:var(--text-muted);">
                        <span>{{ $news->published_at->diffForHumans() }}</span>
                        <svg class="w-3.5 h-3.5 transform translate-x-0 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </p>
                </a>
                @empty
                <div class="flex flex-col items-center justify-center h-48 text-center" style="color:var(--text-muted);">
                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2 2v3m2-3a2 2 0 012 2v3m2-3a2 2 0 00-2-2.5m-6 9h.01M9 16h.01M9 12h.01"/>
                    </svg>
                    <p class="text-xs">No updates found</p>
                </div>
                @endforelse
            </div>
            
            <div class="mt-4 pt-3 flex items-center justify-between text-[10px]" style="border-top:1px solid var(--border); color:var(--text-muted);">
                <span>Scheduled Sync: Daily</span>
                <span>Last Sync: {{ $lastSyncTime }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Design tokens ── */
    const accent     = '#E8C547';
    const dark       = '#1A1A1A';
    const muted      = '#B0AEA6';
    const gridColor  = '#E8E8E0';
    const isDark     = document.documentElement.classList.contains('dark');

    Chart.defaults.font.family   = "'Inter', sans-serif";
    Chart.defaults.color         = isDark ? '#7A7A72' : '#7A7A72';
    Chart.defaults.borderColor   = isDark ? '#2C2C28' : '#E8E8E0';

    /* ────────────────────────────────────────────
       TOP SECTORS — Horizontal Bar
    ──────────────────────────────────────────── */
    const sectorLabels = {!! json_encode($topSectors->pluck('name')) !!};
    const sectorData   = {!! json_encode($topSectors->map(fn($s) => round($s->startups_sum_funding_amount / 10000000, 1))) !!};

    const sectorBg = sectorData.map((_, i) => i < 3 ? dark : '#D4D0C4');

    new Chart(document.getElementById('topSectorsChart'), {
        type: 'bar',
        data: {
            labels: sectorLabels,
            datasets: [{
                label: 'Total Funding (₹Cr)',
                data: sectorData,
                backgroundColor: sectorBg,
                borderRadius: 10,
                borderWidth: 2,
                borderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                borderSkipped: false,
                barThickness: 22,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1000,
                easing: 'easeOutQuart',
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: dark,
                    titleColor: '#F0EFE9',
                    bodyColor: accent,
                    cornerRadius: 12,
                    padding: 12,
                    callbacks: {
                        label: ctx => ` ₹${ctx.raw}Cr`
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { color: isDark ? '#2C2C28' : '#F0EFE9' },
                    border: { display: false },
                    ticks: { font: { size: 11 } },
                    title: {
                        display: true,
                        text: 'Funding in ₹ Crores',
                        font: { size: 10, weight: '600' },
                        color: muted,
                    }
                },
                y: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { font: { size: 11 } },
                }
            }
        }
    });

    /* ────────────────────────────────────────────
       TOP STATES — Vertical Bar
    ──────────────────────────────────────────── */
    const stateLabels = {!! json_encode($topStates->pluck('name')) !!};
    const stateData   = {!! json_encode($topStates->pluck('startups_count')) !!};
    const stateMax    = Math.max(...stateData);

    const stateBg = stateData.map((v, i) =>
        i === 0 ? dark : i === 1 ? '#3A3A38' : '#D4D0C4'
    );
    const accentBg = stateData.map((_, i) => i === 0 ? accent : null);

    new Chart(document.getElementById('topStatesChart'), {
        type: 'bar',
        data: {
            labels: stateLabels,
            datasets: [{
                label: 'Startups',
                data: stateData,
                backgroundColor: stateBg,
                borderRadius: 12,
                borderWidth: 2,
                borderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                borderSkipped: false,
                barThickness: 44,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1000,
                easing: 'easeOutQuart',
                delay: ctx => ctx.dataIndex * 80,
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: dark,
                    titleColor: '#F0EFE9',
                    bodyColor: accent,
                    cornerRadius: 12,
                    padding: 12,
                    callbacks: {
                        label: ctx => ` ${ctx.raw.toLocaleString()} startups`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: isDark ? '#2C2C28' : '#F0EFE9' },
                    border: { display: false },
                    ticks: { font: { size: 11 } },
                    title: {
                        display: true,
                        text: 'Number of Startups',
                        font: { size: 10, weight: '600' },
                        color: muted,
                    }
                },
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { font: { size: 11 } },
                }
            }
        }
    });

    /* ────────────────────────────────────────────
       STATUS — Doughnut
    ──────────────────────────────────────────── */
    new Chart(document.getElementById('statusPieChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Inactive'],
            datasets: [{
                data: [{{ $activeStartups }}, {{ $inactiveStartups }}],
                backgroundColor: [dark, '#D4D0C4'],
                hoverBackgroundColor: [accent, '#B8B4A8'],
                borderWidth: 2,
                borderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            animation: {
                animateRotate: true,
                duration: 1200,
                easing: 'easeOutQuart',
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: dark,
                    titleColor: '#F0EFE9',
                    bodyColor: accent,
                    cornerRadius: 12,
                    padding: 12,
                }
            }
        }
    });

    /* ────────────────────────────────────────────
       Intersection Observer — scroll-in animations
    ──────────────────────────────────────────── */
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity  = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });

    document.querySelectorAll('.animate-fade-in-up').forEach(el => {
        el.style.opacity   = '0';
        el.style.transform = 'translateY(24px)';
        el.style.transition = 'opacity 0.55s ease, transform 0.55s ease';
        observer.observe(el);
    });

    /* ────────────────────────────────────────────
       Progress bar width animation on load
    ──────────────────────────────────────────── */
    setTimeout(() => {
        document.querySelectorAll('.progress-bar-fill').forEach(bar => {
            const target = bar.style.width;
            bar.style.width = '0%';
            requestAnimationFrame(() => {
                setTimeout(() => { bar.style.width = target; }, 100);
            });
        });
    }, 300);

});
</script>
@endsection
