@extends('layouts.app')
@section('title', 'Trends')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Analytics Hub
            </p>
            <h1 class="welcome-greeting">
                Growth & Funding Trends
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                Explore startup registrations and capital trajectory across multiple horizons.
            </p>
        </div>
    </div>

    {{-- ═══════════════ DUAL CHARTS GRID ═══════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 animate-fade-in-up delay-75">
        
        {{-- Yearly Registrations (Bar Chart) --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Year-wise Startup Registrations</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">New DPIIT recognized startups per year</p>
                </div>
                <span class="chip chip-dark">Annual Volume</span>
            </div>
            <div style="height: 320px; position: relative;">
                <canvas id="yearGrowthChart"></canvas>
            </div>
        </div>

        {{-- Monthly Funding Velocity (Line Chart) --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Monthly Funding Velocity</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Aggregated capital deployment over last 24 months</p>
                </div>
                <span class="chip chip-dark" style="background:var(--accent); color:#1A1A1A;">₹ Crores</span>
            </div>
            <div style="height: 320px; position: relative;">
                <canvas id="monthlyTrendChart"></canvas>
            </div>
        </div>
        
    </div>

    {{-- ═══════════════ CUMULATIVE GROWTH LINE CHART ═══════════════ --}}
    <div class="card p-6 animate-fade-in-up delay-150">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-semibold" style="color:var(--text-primary);">Cumulative Ecosystem Expansion</h3>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Aggregate startup registration trajectory</p>
            </div>
            <span class="chip chip-slate">Continuous Growth</span>
        </div>
        <div style="height: 350px; position: relative;">
            <canvas id="cumulativeChart"></canvas>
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

    fetch('/internal-stats/time-trends', {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        }
    })
    .then(r => r.json())
    .then(data => {
        // 1. Year-wise Growth Bar Chart
        new Chart(document.getElementById('yearGrowthChart'), {
            type: 'bar',
            data: {
                labels: data.year_wise.map(d => d.year),
                datasets: [{
                    label: 'New Startups',
                    data: data.year_wise.map(d => d.count),
                    backgroundColor: isDark ? accent : dark,
                    borderRadius: 8,
                    borderSkipped: false,
                    barThickness: 18,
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
                            label: ctx => ` ${parseInt(ctx.raw).toLocaleString()} Startups`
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

        // 2. Monthly Funding Velocity Line Chart
        const rm = data.month_wise.slice(-24);
        const monthlyCtx = document.getElementById('monthlyTrendChart').getContext('2d');
        const monthlyGradient = monthlyCtx.createLinearGradient(0, 0, 0, 300);
        monthlyGradient.addColorStop(0, 'rgba(232, 197, 71, 0.3)');
        monthlyGradient.addColorStop(1, 'rgba(0, 0, 0, 0)');

        new Chart(document.getElementById('monthlyTrendChart'), {
            type: 'line',
            data: {
                labels: rm.map(d => d.month),
                datasets: [{
                    label: 'Funding',
                    data: rm.map(d => (d.total / 10000000).toFixed(1)),
                    borderColor: accent,
                    borderWidth: 3,
                    backgroundColor: monthlyGradient,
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
                        ticks: { 
                            font: { size: 9 }, 
                            color: muted,
                            maxRotation: 45 
                        }
                    }
                }
            }
        });

        // 3. Cumulative Growth Line Chart
        let cumulativeData = [];
        let runningSum = 0;
        data.year_wise.forEach(d => {
            runningSum += d.count;
            cumulativeData.push(runningSum);
        });

        const cumCtx = document.getElementById('cumulativeChart').getContext('2d');
        const cumGradient = cumCtx.createLinearGradient(0, 0, 0, 300);
        cumGradient.addColorStop(0, isDark ? 'rgba(232, 197, 71, 0.2)' : 'rgba(26, 26, 26, 0.12)');
        cumGradient.addColorStop(1, 'rgba(0, 0, 0, 0)');

        new Chart(document.getElementById('cumulativeChart'), {
            type: 'line',
            data: {
                labels: data.year_wise.map(d => d.year),
                datasets: [{
                    label: 'Cumulative Startups',
                    data: cumulativeData,
                    borderColor: isDark ? accent : dark,
                    borderWidth: 3.5,
                    backgroundColor: cumGradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: isDark ? accent : dark,
                    pointBorderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                    pointBorderWidth: 2.5,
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
                            label: ctx => ` ${parseInt(ctx.raw).toLocaleString()} Startups`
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
});
</script>
@endsection

