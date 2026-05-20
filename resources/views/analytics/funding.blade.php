@extends('layouts.app')
@section('title', 'Funding Analytics')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Analytics Hub
            </p>
            <h1 class="welcome-greeting">
                Funding Landscape
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                Track capital flow, funding velocity, and top investments in the ecosystem.
            </p>
        </div>
    </div>

    {{-- ═══════════════ DUAL CHARTS GRID ═══════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 animate-fade-in-up delay-75">
        
        {{-- Total Funding Timeline Chart --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Total Funding Over Time</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Annual aggregate venture capital inflow</p>
                </div>
                <span class="chip chip-dark">₹ Crores</span>
            </div>
            <div style="height: 320px; position: relative;">
                <canvas id="fundingTimelineChart"></canvas>
            </div>
        </div>

        {{-- Average Funding Chart --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Average Deal Size</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Average funding ticket size per startup by year</p>
                </div>
                <span class="chip chip-dark" style="background:var(--accent); color:#1A1A1A;">₹ Lakhs</span>
            </div>
            <div style="height: 320px; position: relative;">
                <canvas id="avgFundingChart"></canvas>
            </div>
        </div>
        
    </div>

    {{-- ═══════════════ TOP FUNDED TABLE CARD ═══════════════ --}}
    <div class="card animate-fade-in-up delay-150 overflow-hidden">
        <div class="p-6 border-b flex items-center justify-between" style="border-color:var(--border);">
            <div>
                <h3 class="text-base font-semibold" style="color:var(--text-primary);">Top 20 Funded Startups</h3>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Leading startups ranked by total capital raised</p>
            </div>
            <span class="chip chip-slate">Verified DPIIT</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Rank</th>
                        <th>Startup</th>
                        <th>Sector</th>
                        <th>State</th>
                        <th>Total Funding</th>
                        <th>Year</th>
                    </tr>
                </thead>
                <tbody id="topFundedBody">
                    {{-- Dynamically populated --}}
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center gap-3">
                                <span class="w-6 h-6 rounded-full border-2 border-t-transparent animate-spin" style="border-color:var(--text-muted); border-top-color:transparent;"></span>
                                <p class="text-xs font-semibold" style="color:var(--text-muted);">Loading startups data...</p>
                            </div>
                        </td>
                    </tr>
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
    const dark = '#1A1A1A';
    const accent = '#E8C547';
    const muted = '#7A7A72';
    const gridColor = isDark ? '#2C2C28' : '#F0EFE9';

    // 1. Fetch and render funding timeline & avg funding
    fetch('/internal-stats/funding-timeline', { 
        headers: { 
            'Accept': 'application/json', 
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content 
        } 
    })
    .then(r => r.json())
    .then(data => {
        const labels = data.map(d => d.year);
        
        // Total Funding Line/Area Chart
        const totalCtx = document.getElementById('fundingTimelineChart').getContext('2d');
        const totalGradient = totalCtx.createLinearGradient(0, 0, 0, 300);
        totalGradient.addColorStop(0, isDark ? 'rgba(232, 197, 71, 0.25)' : 'rgba(26, 26, 26, 0.15)');
        totalGradient.addColorStop(1, 'rgba(0, 0, 0, 0)');

        new Chart(document.getElementById('fundingTimelineChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Funding (₹Cr)',
                    data: data.map(d => (d.total / 10000000).toFixed(1)),
                    borderColor: isDark ? accent : dark,
                    borderWidth: 3,
                    backgroundColor: totalGradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: isDark ? accent : dark,
                    pointBorderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: dark,
                        titleColor: '#F0EFE9',
                        bodyColor: accent,
                        cornerRadius: 12,
                        padding: 12,
                        callbacks: {
                            label: ctx => ` ₹${parseFloat(ctx.raw).toLocaleString()} Cr`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        border: { display: false },
                        ticks: { font: { size: 10 }, color: muted }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { font: { size: 10 }, color: muted }
                    }
                }
            }
        });

        // Average Funding Line/Area Chart
        const avgCtx = document.getElementById('avgFundingChart').getContext('2d');
        const avgGradient = avgCtx.createLinearGradient(0, 0, 0, 300);
        avgGradient.addColorStop(0, 'rgba(232, 197, 71, 0.3)');
        avgGradient.addColorStop(1, 'rgba(0, 0, 0, 0)');

        new Chart(document.getElementById('avgFundingChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Avg Funding (₹L)',
                    data: data.map(d => (d.average / 100000).toFixed(1)),
                    borderColor: accent,
                    borderWidth: 3,
                    backgroundColor: avgGradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: accent,
                    pointBorderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: dark,
                        titleColor: '#F0EFE9',
                        bodyColor: '#FFFFFF',
                        cornerRadius: 12,
                        padding: 12,
                        callbacks: {
                            label: ctx => ` ₹${parseFloat(ctx.raw).toLocaleString()} L`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        border: { display: false },
                        ticks: { font: { size: 10 }, color: muted }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { font: { size: 10 }, color: muted }
                    }
                }
            }
        });
    });

    // 2. Fetch and render Top Funded Startups
    fetch('/internal-stats/top-funded?limit=20', { 
        headers: { 
            'Accept': 'application/json', 
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content 
        } 
    })
    .then(r => r.json())
    .then(data => {
        const tbody = document.getElementById('topFundedBody');
        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-sm" style="color:var(--text-muted);">
                        No funding records found.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = data.map((s, i) => {
            const firstChar = s.name ? s.name.charAt(0).toUpperCase() : '?';
            
            // Render beautiful table row
            return `
                <tr class="transition-all duration-200">
                    <td class="px-6 py-4 font-bold" style="color:var(--text-muted); width: 60px;">
                        #${i + 1}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl font-bold flex items-center justify-center text-xs flex-shrink-0"
                                 style="background:var(--bg-base); color:var(--text-primary); border:1px solid var(--border);">
                                ${firstChar}
                            </div>
                            <div>
                                <span class="font-semibold block" style="color:var(--text-primary);">${s.name}</span>
                                <span class="text-[10px] block uppercase font-medium tracking-wider" style="color:var(--text-muted);">${s.status || 'Active'}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="chip chip-slate">${s.sector}</span>
                    </td>
                    <td class="px-6 py-4" style="color:var(--text-muted);">
                        ${s.state}
                    </td>
                    <td class="px-6 py-4 font-bold text-sm" style="color:var(--text-primary);">
                        ₹${(s.funding_amount / 10000000).toFixed(2)} Cr
                    </td>
                    <td class="px-6 py-4" style="color:var(--text-muted);">
                        ${s.founded_year}
                    </td>
                </tr>
            `;
        }).join('');
    })
    .catch(err => {
        const tbody = document.getElementById('topFundedBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-xs text-red-500 font-semibold">
                    Failed to load top funded startups list.
                </td>
            </tr>
        `;
    });
});
</script>
@endsection

