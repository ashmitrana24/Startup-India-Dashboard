@extends('layouts.app')
@section('title', 'Funding Analytics')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">Funding Analytics</h1>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Track funding trends and top-funded startups</p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold mb-4">Funding Over Time</h3>
            <div style="height: 300px"><canvas id="fundingTimelineChart"></canvas></div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold mb-4">Average Funding per Startup</h3>
            <div style="height: 300px"><canvas id="avgFundingChart"></canvas></div>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-800 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold">Top 20 Funded Startups</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="topFundedTable">
                <thead class="bg-gray-50 dark:bg-slate-800/50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">#</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Name</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Sector</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">State</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Funding</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-slate-400 uppercase">Year</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-800" id="topFundedBody"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? '#1e293b' : '#f1f5f9';

    fetch('/internal-stats/funding-timeline', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } })
    .then(r => r.json())
    .then(data => {
        new Chart(document.getElementById('fundingTimelineChart'), {
            type: 'line',
            data: { labels: data.map(d => d.year), datasets: [{ label: 'Total Funding (₹Cr)', data: data.map(d => (d.total / 10000000).toFixed(1)), borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.1)', fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#6366f1' }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } } }
        });
        new Chart(document.getElementById('avgFundingChart'), {
            type: 'line',
            data: { labels: data.map(d => d.year), datasets: [{ label: 'Avg Funding (₹L)', data: data.map(d => (d.average / 100000).toFixed(1)), borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)', fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#10b981' }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } } }
        });
    });

    fetch('/internal-stats/top-funded?limit=20', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } })
    .then(r => r.json())
    .then(data => {
        const tbody = document.getElementById('topFundedBody');
        tbody.innerHTML = data.map((s, i) => `
            <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50 transition-colors">
                <td class="px-6 py-4 text-gray-500">${i + 1}</td>
                <td class="px-6 py-4 font-medium">${s.name}</td>
                <td class="px-6 py-4"><span class="px-2 py-1 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 rounded-lg text-xs font-medium">${s.sector}</span></td>
                <td class="px-6 py-4 text-gray-600 dark:text-slate-300">${s.state}</td>
                <td class="px-6 py-4 font-semibold text-emerald-600 dark:text-emerald-400">₹${(s.funding_amount / 10000000).toFixed(2)}Cr</td>
                <td class="px-6 py-4 text-gray-600 dark:text-slate-300">${s.founded_year}</td>
            </tr>
        `).join('');
    });
});
</script>
@endsection
