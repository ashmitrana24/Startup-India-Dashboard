@extends('layouts.app')
@section('title', 'Comparison')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">Compare</h1>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Compare states or sectors side by side</p>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800" x-data="comparisonTool()">
        <div class="flex flex-wrap gap-4 items-end mb-6">
            <input type="hidden" x-model="type" value="state">
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-slate-400 mb-1">Select State 1</label>
                <select x-model="id1" class="px-3 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 w-64">
                    <template x-for="s in states" :key="s.id">
                        <option :value="s.id" x-text="s.name"></option>
                    </template>
                </select>
            </div>
            <div class="text-gray-400 dark:text-slate-600 mb-2 px-2">vs</div>
            <div>
                <label class="block text-xs font-medium text-gray-500 dark:text-slate-400 mb-1">Select State 2</label>
                <select x-model="id2" class="px-3 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 w-64">
                    <template x-for="s in states" :key="s.id">
                        <option :value="s.id" x-text="s.name"></option>
                    </template>
                </select>
            </div>
            <button @click="compare()" class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl text-sm font-semibold hover:from-indigo-600 hover:to-violet-700 shadow-lg shadow-indigo-500/25 transition-all">Compare States</button>
        </div>

        {{-- Results --}}
        <div x-show="results.length" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <template x-for="(item, idx) in results" :key="idx">
                    <div class="bg-gray-50 dark:bg-slate-800 rounded-xl p-5">
                        <h4 class="text-lg font-bold mb-3" x-text="item.name"></h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center p-3 bg-white dark:bg-slate-900 rounded-lg">
                                <p class="text-2xl font-bold text-indigo-600 dark:text-indigo-400" x-text="item.total_startups"></p>
                                <p class="text-xs text-gray-500">Startups</p>
                            </div>
                            <div class="text-center p-3 bg-white dark:bg-slate-900 rounded-lg">
                                <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400" x-text="'₹' + (item.total_funding/10000000).toFixed(1) + 'Cr'"></p>
                                <p class="text-xs text-gray-500">Funding</p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            <div style="height:350px"><canvas id="comparisonChart"></canvas></div>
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
        compare() {
            fetch(`/internal-stats/comparison?type=${this.type}&ids[]=${this.id1}&ids[]=${this.id2}`, {headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content}})
            .then(r=>r.json()).then(data=>{
                this.results = data;
                this.$nextTick(()=>{
                    const gc = document.documentElement.classList.contains('dark') ? '#1e293b' : '#f1f5f9';
                    if(this.chart) this.chart.destroy();
                    const allYears = [...new Set(data.flatMap(d=>d.year_data.map(y=>y.year)))].sort();
                    const colors = ['#6366f1','#f43f5e'];
                    this.chart = new Chart(document.getElementById('comparisonChart'),{
                        type:'line',
                        data:{labels:allYears,datasets:data.map((d,i)=>({label:d.name,data:allYears.map(y=>{const f=d.year_data.find(yd=>yd.year===y);return f?f.count:0;}),borderColor:colors[i],backgroundColor:colors[i]+'20',fill:true,tension:0.4,pointRadius:4}))},
                        options:{responsive:true,maintainAspectRatio:false,scales:{y:{beginAtZero:true,grid:{color:gc}},x:{grid:{display:false}}}}
                    });
                });
            });
        }
    };
}
</script>
@endsection
