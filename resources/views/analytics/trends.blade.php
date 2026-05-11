@extends('layouts.app')
@section('title', 'Trends')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">Time-based Trends</h1>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Year-wise and monthly startup growth trends</p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold mb-4">Year-wise Startup Growth</h3>
            <div style="height:350px"><canvas id="yearGrowthChart"></canvas></div>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <h3 class="text-lg font-semibold mb-4">Monthly Funding Trend</h3>
            <div style="height:350px"><canvas id="monthlyTrendChart"></canvas></div>
        </div>
    </div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
        <h3 class="text-lg font-semibold mb-4">Cumulative Growth</h3>
        <div style="height:350px"><canvas id="cumulativeChart"></canvas></div>
    </div>
</div>
@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gc = document.documentElement.classList.contains('dark') ? '#1e293b' : '#f1f5f9';
    fetch('/internal-stats/time-trends', {headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content}})
    .then(r=>r.json()).then(data=>{
        new Chart(document.getElementById('yearGrowthChart'),{type:'bar',data:{labels:data.year_wise.map(d=>d.year),datasets:[{label:'New Startups',data:data.year_wise.map(d=>d.count),backgroundColor:'rgba(99,102,241,0.8)',borderRadius:8,borderSkipped:false}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:gc}},x:{grid:{display:false}}}}});
        const rm=data.month_wise.slice(-24);
        new Chart(document.getElementById('monthlyTrendChart'),{type:'line',data:{labels:rm.map(d=>d.month),datasets:[{label:'Funding',data:rm.map(d=>(d.total/10000000).toFixed(1)),borderColor:'#f59e0b',backgroundColor:'rgba(245,158,11,0.1)',fill:true,tension:0.4,pointRadius:3}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:gc}},x:{grid:{display:false},ticks:{maxRotation:45}}}}});
        let cum=[],s=0;data.year_wise.forEach(d=>{s+=d.count;cum.push(s);});
        new Chart(document.getElementById('cumulativeChart'),{type:'line',data:{labels:data.year_wise.map(d=>d.year),datasets:[{label:'Total',data:cum,borderColor:'#8b5cf6',backgroundColor:'rgba(139,92,246,0.1)',fill:true,tension:0.4,pointRadius:5,pointBackgroundColor:'#8b5cf6'}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:gc}},x:{grid:{display:false}}}}});
    });
});
</script>
@endsection
