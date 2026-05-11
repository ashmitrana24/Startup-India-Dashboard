@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">Dashboard Overview</h1>
            <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Track Startup India progress in real-time</p>
        </div>
        <div class="text-sm text-gray-500 dark:text-slate-400 bg-white dark:bg-slate-800 px-4 py-2 rounded-xl shadow-sm border border-gray-200 dark:border-slate-700">
            📅 {{ now()->format('d M Y, h:i A') }}
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        {{-- Total Startups --}}
        <div class="group relative bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 hover:shadow-xl hover:shadow-indigo-500/5 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-violet-500/5 dark:from-indigo-500/10 dark:to-violet-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <span class="text-xs font-medium px-2 py-1 rounded-full bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">Total</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white" id="stat-total">{{ number_format($totalStartups) }}</p>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Registered Startups</p>
            </div>
        </div>

        {{-- Total Funding --}}
        <div class="group relative bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 hover:shadow-xl hover:shadow-emerald-500/5 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-teal-500/5 dark:from-emerald-500/10 dark:to-teal-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-xs font-medium px-2 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">Funding</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">₹{{ number_format($totalFunding / 10000000, 1) }}Cr</p>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Total Funding Raised</p>
            </div>
        </div>

        {{-- Active Startups --}}
        <div class="group relative bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 hover:shadow-xl hover:shadow-amber-500/5 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-orange-500/5 dark:from-amber-500/10 dark:to-orange-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-xs font-medium px-2 py-1 rounded-full bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400">Active</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($activeStartups) }}</p>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Active Startups</p>
            </div>
        </div>

        {{-- Growth --}}
        <div class="group relative bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 hover:shadow-xl hover:shadow-rose-500/5 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-rose-500/5 to-pink-500/5 dark:from-rose-500/10 dark:to-pink-500/10 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-rose-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg shadow-rose-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <span class="text-xs font-medium px-2 py-1 rounded-full {{ $growthPercentage >= 0 ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400' }}">
                        {{ $growthPercentage >= 0 ? '↑' : '↓' }} {{ abs($growthPercentage) }}%
                    </span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $growthPercentage }}%</p>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">YoY Growth Rate</p>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Top Sectors --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold">Most Profitable Sectors</h3>
                    <p class="text-sm text-gray-500">Top 10 sectors by total funding and YoY growth</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="flex items-center gap-1.5 text-xs font-medium px-2 py-1 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-lg">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Top 3
                    </span>
                    <span class="flex items-center gap-1.5 text-xs font-medium px-2 py-1 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 rounded-lg">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span> Other 7
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                <div class="xl:col-span-2 h-[450px]">
                    <canvas id="topSectorsChart"></canvas>
                </div>
                <div class="space-y-3 overflow-y-auto max-h-[450px] pr-2 custom-scrollbar">
                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Sector Growth Analytics</h4>
                    @foreach($topSectors as $index => $sector)
                    <div class="group flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-transparent hover:border-indigo-500/20 hover:bg-white dark:hover:bg-slate-800 transition-all duration-300">
                        <div class="flex items-center gap-3">
                            <span class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-xl {{ $index < 3 ? 'bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-gray-200 dark:bg-slate-700 text-gray-500 dark:text-slate-400' }} text-xs font-bold">
                                {{ $index + 1 }}
                            </span>
                            <div>
                                <span class="text-sm font-semibold block">{{ $sector->name }}</span>
                                <span class="text-[10px] text-gray-400 font-medium">Ranked #{{ $index + 1 }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="flex items-center gap-1 text-sm font-bold {{ $sector->growth_rate >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $sector->growth_rate >= 0 ? '↑' : '↓' }} {{ abs($sector->growth_rate) }}%
                            </span>
                            <span class="text-[10px] text-gray-500 dark:text-slate-500 uppercase font-medium tracking-tight">YoY Growth</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Top States & Status --}}
        <div class="lg:col-span-2 grid grid-cols-1 xl:grid-cols-3 gap-6">
            {{-- Top States --}}
            <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-semibold">Regional Distribution</h3>
                        <p class="text-sm text-gray-500">Startup density across top 5 states</p>
                    </div>
                </div>
                <div class="h-[400px]">
                    <canvas id="topStatesChart"></canvas>
                </div>
            </div>

            {{-- Startup Status Pie --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 flex flex-col">
                <h3 class="text-lg font-semibold mb-2">Startup Status</h3>
                <p class="text-sm text-gray-500 mb-6">Operational health overview</p>
                
                <div class="flex-1 flex items-center justify-center min-h-[250px]">
                    <canvas id="statusPieChart"></canvas>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-4">
                    <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20">
                        <p class="text-[10px] text-emerald-600 dark:text-emerald-400 uppercase font-bold tracking-wider">Active</p>
                        <p class="text-xl font-bold text-emerald-700 dark:text-emerald-300">{{ number_format($activeStartups) }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700">
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 uppercase font-bold tracking-wider">Inactive</p>
                        <p class="text-xl font-bold text-slate-700 dark:text-slate-300">{{ number_format($inactiveStartups) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Startups Table --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-800 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold">Recent Startups</h3>
            <p class="text-sm text-gray-500 dark:text-slate-400">Latest registered startups on the platform</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-slate-800/50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Name</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Sector</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider">State</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Funding</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Year</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
                    @foreach($recentStartups as $startup)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-6 py-4 font-medium">{{ $startup->name }}</td>
                        <td class="px-6 py-4"><span class="px-2 py-1 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 rounded-lg text-xs font-medium">{{ $startup->sector->name }}</span></td>
                        <td class="px-6 py-4 text-gray-600 dark:text-slate-300">{{ $startup->state->name }}</td>
                        <td class="px-6 py-4 font-semibold text-emerald-600 dark:text-emerald-400">₹{{ number_format($startup->funding_amount / 100000, 1) }}L</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-slate-300">{{ $startup->founded_year }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $startup->status === 'active' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400' : 'bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-slate-400' }}">
                                {{ ucfirst($startup->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#94a3b8' : '#64748b';
    const gridColor = isDark ? '#1e293b' : '#f1f5f9';

    Chart.defaults.color = textColor;
    Chart.defaults.borderColor = gridColor;

    // Top Sectors Horizontal Bar (Profitability)
    new Chart(document.getElementById('topSectorsChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($topSectors->pluck('name')) !!},
            datasets: [{
                label: 'Total Funding (₹Cr)',
                data: {!! json_encode($topSectors->map(fn($s) => round($s->startups_sum_funding_amount / 10000000, 1))) !!},
                backgroundColor: {!! json_encode($topSectors->map(fn($s, $i) => $i < 3 ? '#6366f1' : '#94a3b8')) !!},
                borderColor: '#000000',
                borderWidth: 1,
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 24,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return ` Funding: ₹${context.raw}Cr`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { color: gridColor },
                    title: { display: true, text: 'Funding in ₹ Crores', font: { size: 10 } }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });

    // Top States Bar
    new Chart(document.getElementById('topStatesChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($topStates->pluck('name')) !!},
            datasets: [{
                label: 'Startups',
                data: {!! json_encode($topStates->pluck('startups_count')) !!},
                backgroundColor: 'rgba(99, 102, 241, 0.8)',
                borderColor: '#000000',
                borderWidth: 1,
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 40,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: gridColor },
                    title: { display: true, text: 'Number of Startups', font: { size: 10 } }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Startup Status Pie
    new Chart(document.getElementById('statusPieChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Inactive'],
            datasets: [{
                data: [{{ $activeStartups }}, {{ $inactiveStartups }}],
                backgroundColor: ['#10b981', '#94a3b8'],
                borderColor: '#000000',
                borderWidth: 1,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyleWidth: 10,
                        font: { size: 11, weight: '600' }
                    }
                }
            }
        }
    });
});
</script>
@endsection
