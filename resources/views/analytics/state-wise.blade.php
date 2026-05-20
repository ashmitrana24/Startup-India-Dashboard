@extends('layouts.app')
@section('title', 'State Analytics')

@section('content')
<div class="space-y-6">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Analytics Hub
            </p>
            <h1 class="welcome-greeting">
                State-wise Distribution
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                Explore startup density and regional growth across India.
            </p>
        </div>
    </div>

    {{-- ═══════════════ FILTER ROW ═══════════════ --}}
    <div class="card p-4 animate-fade-in-up delay-75">
        <div class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1 w-full relative">
                <label class="block text-[10px] font-bold uppercase tracking-wider mb-2" style="color:var(--text-muted);">
                    Filter by Year
                </label>
                <div class="relative">
                    <select id="filter-year" class="w-full pl-4 pr-10 py-2.5 rounded-xl text-sm appearance-none focus:outline-none focus:ring-2"
                            style="background:var(--bg-base); border:1px solid var(--border); color:var(--text-primary); transition:var(--transition);">
                        <option value="">All Years</option>
                        @for($y = 2026; $y >= 2016; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>
            
            <div class="flex-1 w-full relative">
                <label class="block text-[10px] font-bold uppercase tracking-wider mb-2" style="color:var(--text-muted);">
                    Filter by Sector
                </label>
                <div class="relative">
                    <select id="filter-sector" class="w-full pl-4 pr-10 py-2.5 rounded-xl text-sm appearance-none focus:outline-none focus:ring-2"
                            style="background:var(--bg-base); border:1px solid var(--border); color:var(--text-primary); transition:var(--transition);">
                        <option value="">All Sectors</option>
                        @foreach($sectors as $sector)
                        <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                        @endforeach
                    </select>
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>

            <button onclick="loadStateData()" 
                    class="w-full md:w-auto px-8 py-2.5 rounded-xl text-sm font-bold transition-all duration-200"
                    style="background:#1A1A1A; color:var(--accent); border:1px solid #1A1A1A;"
                    onmouseover="this.style.background='var(--accent)'; this.style.color='#1A1A1A'; this.style.borderColor='var(--accent)';"
                    onmouseout="this.style.background='#1A1A1A'; this.style.color='var(--accent)'; this.style.borderColor='#1A1A1A';">
                Apply Filters
            </button>
        </div>
    </div>

    {{-- ═══════════════ MAIN CONTENT GRID ═══════════════ --}}
    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 animate-fade-in-up delay-150">
        
        {{-- ── Chart Card (3/4) ── --}}
        <div class="card p-6 xl:col-span-3">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Density Landscape</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Visualized startup concentration by state</p>
                </div>
                <span class="chip chip-dark">Interactive</span>
            </div>
            <div style="height: 600px; position:relative;">
                <canvas id="stateChart"></canvas>
            </div>
        </div>

        {{-- ── Detailed List Card (1/4) ── --}}
        <div class="card p-6 flex flex-col xl:col-span-1">
            <div class="mb-5">
                <h3 class="text-base font-semibold" style="color:var(--text-primary);">Breakdown</h3>
                <p class="text-xs mt-0.5" style="color:var(--text-muted);">Complete rank list</p>
            </div>
            
            <div id="state-list-container" class="flex-1 overflow-y-auto space-y-1.5 pr-2 custom-scrollbar" style="max-height: 600px;">
                <!-- Loading State -->
                <div class="flex flex-col items-center justify-center h-full gap-3">
                    <span class="w-6 h-6 rounded-full border-2 border-t-transparent animate-spin" style="border-color:var(--text-muted); border-top-color:transparent;"></span>
                    <p class="text-xs font-semibold" style="color:var(--text-muted);">Loading data...</p>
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
    
    // Show loading state
    listContainer.innerHTML = `
        <div class="flex flex-col items-center justify-center h-full py-12 gap-3">
            <span class="w-6 h-6 rounded-full border-2 border-t-transparent animate-spin" style="border-color:var(--text-muted); border-top-color:transparent;"></span>
            <p class="text-xs font-semibold" style="color:var(--text-muted);">Fetching data...</p>
        </div>
    `;

    let url = '/internal-stats/state-wise?';
    if (year) url += 'year=' + year + '&';
    if (sector) url += 'sector=' + sector;

    fetch(url, { 
        headers: { 
            'Accept': 'application/json', 
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content 
        } 
    })
    .then(r => {
        if (!r.ok) throw new Error('Network response was not ok');
        return r.json();
    })
    .then(data => {
        
        // Setup tokens for JS
        const isDark = document.documentElement.classList.contains('dark');
        const accent = '#E8C547';
        const dark = '#1A1A1A';
        const muted = '#7A7A72';
        const gridColor = isDark ? '#2C2C28' : '#F0EFE9';

        // ── UPDATE CHART ──
        if (stateChart) stateChart.destroy();
        
        const chartData = data.filter(d => d.startups_count > 0);
        
        // Dynamic background colors (top 1 dark, 2-3 accent, rest muted/cream)
        const bgColors = chartData.map((d, i) => {
            if (i === 0) return dark;
            if (i < 3) return accent;
            return '#D4D0C4'; // neutral pill
        });

        stateChart = new Chart(document.getElementById('stateChart'), {
            type: 'bar', // Using horizontal bar for better readability of many states
            data: {
                labels: chartData.map(d => d.name),
                datasets: [{
                    label: 'Startups',
                    data: chartData.map(d => d.startups_count),
                    backgroundColor: bgColors,
                    borderRadius: 8,
                    borderWidth: 2,
                    borderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                    borderSkipped: false,
                    barThickness: 16,
                }]
            },
            options: {
                indexAxis: 'y', // Set to 'y' for horizontal bar
                responsive: true, 
                maintainAspectRatio: false,
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart',
                    delay: (context) => context.dataIndex * 20, // Staggered animation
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
                            label: ctx => ` ${ctx.raw.toLocaleString()} Startups`
                        }
                    }
                },
                scales: { 
                    x: { 
                        beginAtZero: true, 
                        grid: { color: gridColor },
                        border: { display: false },
                        ticks: { font: { size: 10 }, color: muted },
                        title: {
                            display: true,
                            text: 'Number of Startups',
                            font: { size: 10, weight: '600' },
                            color: muted,
                        }
                    }, 
                    y: { 
                        grid: { display: false },
                        border: { display: false },
                        ticks: { 
                            font: { size: 11, family: "'Inter', sans-serif" },
                            color: isDark ? '#F0EFE9' : '#1A1A1A'
                        }
                    } 
                }
            }
        });

        // ── UPDATE LIST ──
        listContainer.innerHTML = '';
        if (data.length === 0) {
            listContainer.innerHTML = `
                <div class="flex flex-col items-center justify-center py-10 gap-2">
                    <svg class="w-8 h-8" style="color:var(--border);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    <p class="text-xs font-semibold" style="color:var(--text-muted);">No results found</p>
                </div>
            `;
        } else {
            data.forEach((state, index) => {
                const div = document.createElement('div');
                div.className = 'flex items-center justify-between p-3 rounded-2xl transition-all duration-200 group';
                div.style.background = 'var(--bg-base)';
                div.onmouseover = function() { this.style.background = 'var(--border)'; }
                div.onmouseout = function() { this.style.background = 'var(--bg-base)'; }
                
                // Styling ranks
                let rankStyle = '';
                if (state.startups_count > 0) {
                    if (index === 0) rankStyle = 'background:#1A1A1A; color:var(--accent);';
                    else if (index < 3) rankStyle = 'background:var(--accent); color:#1A1A1A;';
                    else rankStyle = 'background:var(--border); color:var(--text-muted);';
                } else {
                    rankStyle = 'background:transparent; color:var(--border);';
                }

                div.innerHTML = `
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 flex items-center justify-center rounded-xl text-[10px] font-bold flex-shrink-0" style="${rankStyle}">
                            ${index + 1}
                        </span>
                        <span class="text-sm font-medium truncate" style="color:var(--text-primary); max-width: 140px;">
                            ${state.name}
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 flex-shrink-0">
                        <span class="text-sm font-bold" style="${state.startups_count > 0 ? 'color:var(--text-primary);' : 'color:var(--text-muted); opacity: 0.5;'}">
                            ${state.startups_count.toLocaleString()}
                        </span>
                    </div>
                `;
                listContainer.appendChild(div);
            });
        }
    })
    .catch(error => {
        console.error('Error loading state data:', error);
        listContainer.innerHTML = `
            <div class="flex flex-col items-center justify-center py-10 gap-2">
                <svg class="w-8 h-8" style="color:#EF4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <p class="text-xs font-semibold" style="color:#EF4444;">Data fetch failed</p>
                <p class="text-[10px]" style="color:var(--text-muted);">Please check console or retry</p>
            </div>
        `;
    });
}

document.addEventListener('DOMContentLoaded', loadStateData);
</script>
@endsection
