@extends('layouts.app')
@section('title', 'Sector Analytics')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Analytics Hub
            </p>
            <h1 class="welcome-greeting">
                Sector Distribution
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                Breakdown of startups and funding across industry sectors.
            </p>
        </div>
    </div>

    {{-- ═══════════════ TOP ROW GRID ═══════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in-up delay-75">
        
        {{-- ── Sector Donut (1/3) ── --}}
        <div class="card p-6 flex flex-col">
            <div class="mb-5">
                <h3 class="text-base font-semibold" style="color:var(--text-primary);">Sector Share</h3>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Proportion of startups</p>
            </div>
            <div class="flex-1 flex items-center justify-center relative" style="min-height:300px;">
                <canvas id="sectorPieChart"></canvas>
            </div>
        </div>

        {{-- ── Sector Bar (2/3) ── --}}
        <div class="card p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Startup Count by Sector</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Total registered startups per industry</p>
                </div>
                <span class="chip chip-dark">Volume</span>
            </div>
            <div style="height:300px;">
                <canvas id="sectorBarChart"></canvas>
            </div>
        </div>
    </div>

    {{-- ═══════════════ BOTTOM ROW ═══════════════ --}}
    <div class="card p-6 animate-fade-in-up delay-150">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-semibold" style="color:var(--text-primary);">Sector Funding Landscape</h3>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Total capital raised in ₹ Crores</p>
            </div>
            <span class="chip chip-green">Capital</span>
        </div>
        <div style="height:350px;">
            <canvas id="sectorFundingChart"></canvas>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Theme tokens
    const isDark = document.documentElement.classList.contains('dark');
    const accent = '#E8C547';
    const dark = '#1A1A1A';
    const muted = '#7A7A72';
    const gridColor = isDark ? '#2C2C28' : '#F0EFE9';
    const textPrimary = isDark ? '#F0EFE9' : '#1A1A1A';

    // A curated palette for the pie chart that fits the warm/dark theme
    const pieColors = [
        dark, accent, '#D4D0C4', '#3A3A38', '#E8E8E0', 
        '#A09E96', '#C9A800', '#252520', '#F7F6F0', '#6B6B63'
    ];

    fetch('/internal-stats/sector-wise', { 
        headers: { 
            'Accept': 'application/json', 
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content 
        } 
    })
    .then(r => r.json())
    .then(data => {
        
        const labels = data.map(d => d.name);
        const counts = data.map(d => d.count);
        const funding = data.map(d => (d.total_funding / 10000000).toFixed(1));

        // ── 1. PIE CHART ──
        new Chart(document.getElementById('sectorPieChart'), {
            type: 'doughnut',
            data: { 
                labels: labels, 
                datasets: [{ 
                    data: counts, 
                    backgroundColor: pieColors.slice(0, data.length), 
                    borderWidth: 2, 
                    borderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                    hoverOffset: 8 
                }] 
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                cutout: '65%',
                animation: { duration: 1200, easing: 'easeOutQuart' },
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

        // ── 2. BAR CHART (Counts) ──
        // Highlight top sector with Dark, 2-3 with Accent, rest Muted
        const barColors = counts.map((c, i) => {
            if (i === 0) return dark;
            if (i < 3) return accent;
            return '#D4D0C4';
        });

        new Chart(document.getElementById('sectorBarChart'), {
            type: 'bar',
            data: { 
                labels: labels, 
                datasets: [{ 
                    label: 'Startups', 
                    data: counts, 
                    backgroundColor: barColors, 
                    borderRadius: 8, 
                    borderWidth: 2,
                    borderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                    borderSkipped: false,
                    barThickness: 16,
                }] 
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                indexAxis: 'y', 
                animation: { duration: 1000, easing: 'easeOutQuart', delay: ctx => ctx.dataIndex * 30 },
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: dark,
                        titleColor: '#F0EFE9',
                        bodyColor: accent,
                        cornerRadius: 12,
                        padding: 12,
                    }
                }, 
                scales: { 
                    x: { 
                        beginAtZero: true, 
                        grid: { color: gridColor }, 
                        border: { display: false },
                        ticks: { color: muted, font: { size: 10 } } 
                    }, 
                    y: { 
                        grid: { display: false }, 
                        border: { display: false },
                        ticks: { color: textPrimary, font: { size: 11 } } 
                    } 
                } 
            }
        });

        // ── 3. FUNDING CHART ──
        new Chart(document.getElementById('sectorFundingChart'), {
            type: 'bar',
            data: { 
                labels: labels, 
                datasets: [{ 
                    label: 'Total Funding (₹Cr)', 
                    data: funding, 
                    backgroundColor: dark, // Use dark for the bars
                    hoverBackgroundColor: accent, // Accent on hover
                    borderRadius: 10, 
                    borderWidth: 2,
                    borderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                    borderSkipped: false,
                    barThickness: 24,
                }] 
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                animation: { duration: 1000, easing: 'easeOutQuart', delay: ctx => ctx.dataIndex * 40 },
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: dark,
                        titleColor: '#F0EFE9',
                        bodyColor: accent,
                        cornerRadius: 12,
                        padding: 12,
                        callbacks: { label: ctx => ` ₹${ctx.raw}Cr` }
                    }
                }, 
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        grid: { color: gridColor }, 
                        border: { display: false },
                        ticks: { color: muted, font: { size: 11 } },
                        title: { display: true, text: 'Funding in ₹ Crores', color: muted, font: { size: 10, weight: '600' } }
                    }, 
                    x: { 
                        grid: { display: false }, 
                        border: { display: false },
                        ticks: { color: textPrimary, font: { size: 11 }, maxRotation: 45, minRotation: 45 } 
                    } 
                } 
            }
        });
    });
});
</script>
@endsection
