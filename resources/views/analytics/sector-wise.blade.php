@extends('layouts.app')
@section('title', 'Sector-wise Analytics')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">Sector-wise Analytics</h1>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Distribution of startups across industry sectors</p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold mb-4">Sector Distribution</h3>
            <div style="height: 400px"><canvas id="sectorPieChart"></canvas></div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold mb-4">Startups by Sector</h3>
            <div style="height: 400px"><canvas id="sectorBarChart"></canvas></div>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
        <h3 class="text-lg font-semibold mb-4">Sector Funding Comparison</h3>
        <div style="height: 350px"><canvas id="sectorFundingChart"></canvas></div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? '#1e293b' : '#f1f5f9';
    const colors = ['#6366f1','#8b5cf6','#ec4899','#f43f5e','#f97316','#eab308','#22c55e','#14b8a6','#06b6d4','#3b82f6','#a855f7','#d946ef','#f59e0b','#10b981','#0ea5e9','#8b5cf6','#6d28d9','#be185d'];

    fetch('/internal-stats/sector-wise', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } })
    .then(r => r.json())
    .then(data => {
        new Chart(document.getElementById('sectorPieChart'), {
            type: 'doughnut',
            data: { labels: data.map(d => d.name), datasets: [{ data: data.map(d => d.count), backgroundColor: colors.slice(0, data.length), borderWidth: 0, hoverOffset: 10 }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { position: 'right', labels: { padding: 12, usePointStyle: true, pointStyleWidth: 8, font: { size: 11 } } } } }
        });
        new Chart(document.getElementById('sectorBarChart'), {
            type: 'bar',
            data: { labels: data.map(d => d.name), datasets: [{ label: 'Count', data: data.map(d => d.count), backgroundColor: colors.slice(0, data.length).map(c => c + 'cc'), borderRadius: 6, borderSkipped: false }] },
            options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, grid: { color: gridColor } }, y: { grid: { display: false } } } }
        });
        new Chart(document.getElementById('sectorFundingChart'), {
            type: 'bar',
            data: { labels: data.map(d => d.name), datasets: [{ label: 'Total Funding (₹Cr)', data: data.map(d => (d.total_funding / 10000000).toFixed(1)), backgroundColor: 'rgba(16, 185, 129, 0.7)', borderRadius: 6, borderSkipped: false }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } } }
        });
    });
});
</script>
@endsection
