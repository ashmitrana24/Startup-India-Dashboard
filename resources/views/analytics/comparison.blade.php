@extends('layouts.app')
@section('title', 'Comparison')

@section('content')
<div class="space-y-6" x-data="comparisonTool()">

    {{-- ═══════════════ HEADER ROW ═══════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 animate-fade-in-up">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest mb-1" style="color:var(--accent);">
                Analytics Hub
            </p>
            <h1 class="welcome-greeting">
                Cross-Entity Comparison
            </h1>
            <p class="text-sm mt-1" style="color:var(--text-muted);">
                Analyze and overlay growth rates, funding counts, and metrics side by side.
            </p>
        </div>
    </div>

    {{-- ═══════════════ CONTROLS CARD ═══════════════ --}}
    <div class="card p-6 animate-fade-in-up delay-75">
        
        {{-- Segment Toggle (State vs Sector) --}}
        <div class="flex items-center gap-2 mb-6 p-1.5 rounded-2xl max-w-sm" style="background:var(--bg-base); border:1px solid var(--border);">
            <button @click="setType('state')" 
                    class="flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all duration-200"
                    :style="type === 'state' ? 'background:#1A1A1A; color:var(--accent); shadow:var(--shadow-card);' : 'background:transparent; color:var(--text-muted);'">
                States
            </button>
            <button @click="setType('sector')" 
                    class="flex-1 py-2 px-4 rounded-xl text-xs font-bold transition-all duration-200"
                    :style="type === 'sector' ? 'background:#1A1A1A; color:var(--accent); shadow:var(--shadow-card);' : 'background:transparent; color:var(--text-muted);'">
                Sectors
            </button>
        </div>

        <div class="flex flex-col md:flex-row gap-4 items-end">
            {{-- Dropdown 1 --}}
            <div class="flex-1 w-full relative">
                <label class="block text-[10px] font-bold uppercase tracking-wider mb-2" style="color:var(--text-muted);">
                    Select <span x-text="type === 'state' ? 'State 1' : 'Sector 1'"></span>
                </label>
                <div class="relative">
                    <select x-model="id1" class="w-full pl-4 pr-10 py-2.5 rounded-xl text-sm appearance-none focus:outline-none focus:ring-2"
                            style="background:var(--bg-base); border:1px solid var(--border); color:var(--text-primary); transition:var(--transition);">
                        <template x-for="item in (type === 'state' ? states : sectors)" :key="item.id">
                            <option :value="item.id" x-text="item.name" :selected="item.id == id1"></option>
                        </template>
                    </select>
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>
            
            <div class="text-xs font-bold uppercase py-3 px-2 self-center" style="color:var(--text-muted);">
                VS
            </div>

            {{-- Dropdown 2 --}}
            <div class="flex-1 w-full relative">
                <label class="block text-[10px] font-bold uppercase tracking-wider mb-2" style="color:var(--text-muted);">
                    Select <span x-text="type === 'state' ? 'State 2' : 'Sector 2'"></span>
                </label>
                <div class="relative">
                    <select x-model="id2" class="w-full pl-4 pr-10 py-2.5 rounded-xl text-sm appearance-none focus:outline-none focus:ring-2"
                            style="background:var(--bg-base); border:1px solid var(--border); color:var(--text-primary); transition:var(--transition);">
                        <template x-for="item in (type === 'state' ? states : sectors)" :key="item.id">
                            <option :value="item.id" x-text="item.name" :selected="item.id == id2"></option>
                        </template>
                    </select>
                    <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none" style="color:var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </div>

            {{-- Action Button --}}
            <button @click="compare()" 
                    class="w-full md:w-auto px-8 py-2.5 rounded-xl text-sm font-bold transition-all duration-200"
                    style="background:#1A1A1A; color:var(--accent); border:1px solid #1A1A1A;"
                    onmouseover="this.style.background='var(--accent)'; this.style.color='#1A1A1A'; this.style.borderColor='var(--accent)';"
                    onmouseout="this.style.background='#1A1A1A'; this.style.color='var(--accent)'; this.style.borderColor='#1A1A1A';">
                Compare
            </button>
        </div>
    </div>

    {{-- ═══════════════ COMPARISON RESULTS SECTION ═══════════════ --}}
    <div x-show="results.length" x-transition class="space-y-6 animate-fade-in-up">
        
        {{-- Side-by-Side Stat Bento Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <template x-for="(item, idx) in results" :key="idx">
                <div class="card p-6" style="border-left: 5px solid;" :style="idx === 0 ? 'border-left-color:#1A1A1A;' : 'border-left-color:var(--accent);'">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-bold" style="color:var(--text-primary);" x-text="item.name"></h4>
                        <span class="chip" :class="idx === 0 ? 'chip-dark' : 'chip-amber'" x-text="idx === 0 ? 'Primary' : 'Comparison'"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl" style="background:var(--bg-base); border:1px solid var(--border);">
                            <span class="block text-[10px] font-bold uppercase tracking-wider mb-1" style="color:var(--text-muted);">Startups Count</span>
                            <span class="text-2xl font-extrabold" style="color:var(--text-primary);" x-text="item.total_startups.toLocaleString()"></span>
                        </div>
                        <div class="p-4 rounded-2xl" style="background:var(--bg-base); border:1px solid var(--border);">
                            <span class="block text-[10px] font-bold uppercase tracking-wider mb-1" style="color:var(--text-muted);">Total Capital Raised</span>
                            <span class="text-2xl font-extrabold" style="color:var(--text-primary);" x-text="item.total_funding > 100000000 ? '₹' + (item.total_funding/10000000).toFixed(1) + ' Cr' : '₹' + (item.total_funding/100000).toFixed(1) + ' L'"></span>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Line Overlay Chart Card --}}
        <div class="card p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-semibold" style="color:var(--text-primary);">Comparative Growth Trajectory</h3>
                    <p class="text-xs mt-0.5" style="color:var(--text-muted);">Overlapping yearly registration timeline comparison</p>
                </div>
                <span class="chip chip-slate">Overlay Model</span>
            </div>
            <div style="height: 350px; position:relative;">
                <canvas id="comparisonChart"></canvas>
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
function comparisonTool() {
    return {
        type: 'state',
        id1: '{{ $states->first()->id ?? 1 }}',
        id2: '{{ $states->skip(1)->first()->id ?? 2 }}',
        states: {!! $states->toJson() !!},
        sectors: {!! $sectors->toJson() !!},
        results: [],
        chart: null,

        setType(newType) {
            this.type = newType;
            if (newType === 'state') {
                this.id1 = this.states[0]?.id || '';
                this.id2 = this.states[1]?.id || '';
            } else {
                this.id1 = this.sectors[0]?.id || '';
                this.id2 = this.sectors[1]?.id || '';
            }
            this.results = [];
            if(this.chart) this.chart.destroy();
        },

        compare() {
            fetch(`/internal-stats/comparison?type=${this.type}&ids[]=${this.id1}&ids[]=${this.id2}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                }
            })
            .then(r => r.json())
            .then(data => {
                this.results = data;
                this.$nextTick(() => {
                    const isDark = document.documentElement.classList.contains('dark');
                    const dark = '#1A1A1A';
                    const accent = '#E8C547';
                    const muted = '#7A7A72';
                    const gridColor = isDark ? '#2C2C28' : '#F0EFE9';

                    if (this.chart) this.chart.destroy();

                    // Generate distinct unified list of years from both datasets
                    const allYears = [...new Set(data.flatMap(d => d.year_data.map(y => y.year)))].sort();
                    
                    const datasetColors = [
                        isDark ? '#F0EFE9' : dark, // line 1
                        accent                      // line 2
                    ];

                    this.chart = new Chart(document.getElementById('comparisonChart'), {
                        type: 'line',
                        data: {
                            labels: allYears,
                            datasets: data.map((d, i) => {
                                const datasetCtx = document.getElementById('comparisonChart').getContext('2d');
                                const grad = datasetCtx.createLinearGradient(0, 0, 0, 300);
                                grad.addColorStop(0, i === 0 ? 'rgba(26,26,26,0.1)' : 'rgba(232,197,71,0.2)');
                                grad.addColorStop(1, 'rgba(0,0,0,0)');

                                return {
                                    label: d.name,
                                    data: allYears.map(year => {
                                        const f = d.year_data.find(yd => yd.year === year);
                                        return f ? f.count : 0;
                                    }),
                                    borderColor: datasetColors[i],
                                    borderWidth: 3,
                                    backgroundColor: grad,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 4,
                                    pointHoverRadius: 6,
                                    pointBackgroundColor: datasetColors[i],
                                    pointBorderColor: isDark ? '#1C1C1A' : '#FFFFFF',
                                    pointBorderWidth: 2,
                                };
                            })
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top',
                                    labels: {
                                        boxWidth: 12,
                                        boxHeight: 12,
                                        font: { size: 11, family: "'Inter', sans-serif" },
                                        color: isDark ? '#F0EFE9' : '#1A1A1A'
                                    }
                                },
                                tooltip: {
                                    backgroundColor: dark,
                                    titleColor: '#F0EFE9',
                                    bodyColor: accent,
                                    cornerRadius: 12,
                                    padding: 12,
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
        }
    };
}
</script>
@endsection

