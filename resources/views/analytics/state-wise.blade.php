@extends('layouts.app')
@section('title', 'State-wise Analytics')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">State-wise Analytics</h1>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Startup distribution across Indian states</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 flex flex-col md:flex-row gap-6 items-end">
        <div class="flex-1 w-full">
            <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-2">Filter by Year</label>
            <select id="filter-year" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-slate-800 border-gray-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 transition-all">
                <option value="">All Years</option>
                @for($y = 2026; $y >= 2016; $y--)
                <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div class="flex-1 w-full">
            <label class="block text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-2">Filter by Sector</label>
            <select id="filter-sector" class="w-full px-4 py-2.5 bg-gray-50 dark:bg-slate-800 border-gray-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 transition-all">
                <option value="">All Sectors</option>
                @foreach($sectors as $sector)
                <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                @endforeach
            </select>
        </div>
        <button onclick="loadStateData()" class="w-full md:w-auto px-10 py-2.5 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl text-sm font-bold hover:from-indigo-600 hover:to-violet-700 transition-all shadow-lg shadow-indigo-500/25 active:scale-95">
            Apply Filters
        </button>
    </div>

    {{-- Results Row --}}
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
        {{-- Chart Card --}}
        <div class="xl:col-span-3 bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-sm border border-gray-200 dark:border-slate-800">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Startup Density Map</h3>
                <span class="px-3 py-1 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 text-[10px] font-bold uppercase tracking-widest rounded-full">Visual Data</span>
            </div>
            <div style="height: 650px"><canvas id="stateChart"></canvas></div>
        </div>

        {{-- Detailed List Card --}}
        <div class="xl:col-span-1 bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-sm border border-gray-200 dark:border-slate-800 flex flex-col">
            <h3 class="text-lg font-semibold mb-1">State-wise Breakdown</h3>
            <p class="text-xs text-gray-500 mb-6">Complete list of startup counts per state</p>
            
            <div id="state-list-container" class="flex-1 overflow-y-auto pr-2 custom-scrollbar space-y-2" style="max-height: 600px;">
                <!-- States will be injected here -->
                <div class="flex items-center justify-center h-full text-gray-400">
                    <p class="text-sm">Loading state data...</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let stateChart;

function loadStateData() {
    const year = document.getElementById('filter-year').value;
    const sector = document.getElementById('filter-sector').value;
    const listContainer = document.getElementById('state-list-container');
    
    let url = '/internal-stats/state-wise?';
    if (year) url += 'year=' + year + '&';
    if (sector) url += 'sector=' + sector;

    fetch(url, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } })
    .then(r => {
        if (!r.ok) throw new Error('Network response was not ok');
        return r.json();
    })
    .then(data => {
        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? '#1e293b' : '#f1f5f9';
        const textColor = isDark ? '#94a3b8' : '#64748b';

        // Update Chart
        if (stateChart) stateChart.destroy();
        
        // Filter out zero-count states for the chart to keep it clean, but keep all for the list
        const chartData = data.filter(d => d.startups_count > 0);

        stateChart = new Chart(document.getElementById('stateChart'), {
            type: 'bar',
            data: {
                labels: chartData.map(d => d.name),
                datasets: [{
                    label: 'Startups',
                    data: chartData.map(d => d.startups_count),
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderColor: '#000000',
                    borderWidth: 1,
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, indexAxis: 'y',
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        padding: 12,
                        backgroundColor: isDark ? '#0f172a' : '#ffffff',
                        titleColor: isDark ? '#ffffff' : '#0f172a',
                        bodyColor: isDark ? '#94a3b8' : '#64748b',
                        borderColor: isDark ? '#1e293b' : '#e2e8f0',
                        borderWidth: 1,
                    }
                },
                scales: { 
                    x: { 
                        beginAtZero: true, 
                        grid: { color: gridColor },
                        ticks: { color: textColor }
                    }, 
                    y: { 
                        grid: { display: false },
                        ticks: { color: textColor, font: { size: 11 } }
                    } 
                }
            }
        });

        // Update List
        listContainer.innerHTML = '';
        if (data.length === 0) {
            listContainer.innerHTML = '<div class="text-center py-8 text-gray-500">No states found</div>';
        } else {
            data.forEach((state, index) => {
                const div = document.createElement('div');
                div.className = 'group flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-slate-800/50 border border-transparent hover:border-indigo-500/20 hover:bg-white dark:hover:bg-slate-800 transition-all duration-200';
                div.innerHTML = `
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 flex items-center justify-center rounded-lg ${state.startups_count > 0 ? 'bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400' : 'bg-gray-200 dark:bg-slate-700 text-gray-400'} text-[10px] font-bold">
                            ${index + 1}
                        </span>
                        <span class="text-sm font-medium text-gray-700 dark:text-slate-300">${state.name}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold ${state.startups_count > 0 ? 'text-gray-900 dark:text-white' : 'text-gray-400'}">${state.startups_count}</span>
                        <span class="text-[10px] text-gray-400 font-medium">startups</span>
                    </div>
                `;
                listContainer.appendChild(div);
            });
        }
    })
    .catch(error => {
        console.error('Error loading state data:', error);
        listContainer.innerHTML = '<div class="text-center py-8 text-rose-500"><p class="text-sm font-semibold">Failed to load data</p><p class="text-xs mt-1">Please try logging in again</p></div>';
    });
}

document.addEventListener('DOMContentLoaded', loadStateData);
</script>
@endsection
