@extends('layouts.app')
@section('title', 'Insights')
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">🧠 AI-Powered Insights</h1>
        <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">Intelligent analysis of Startup India data</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Fastest Growing Sector --}}
        <div class="group bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl p-6 text-white shadow-xl shadow-indigo-500/20 hover:shadow-2xl hover:shadow-indigo-500/30 transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">🚀</div>
                <h3 class="font-semibold">Fastest Growing Sector</h3>
            </div>
            <p class="text-3xl font-bold">{{ $fastestSector->name ?? 'N/A' }}</p>
            <p class="text-indigo-100 text-sm mt-2">{{ $fastestSector->startups_count ?? 0 }} new startups in last 2 years</p>
        </div>

        {{-- Top State --}}
        <div class="group bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-6 text-white shadow-xl shadow-emerald-500/20 hover:shadow-2xl hover:shadow-emerald-500/30 transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">🏆</div>
                <h3 class="font-semibold">Top Performing State</h3>
            </div>
            <p class="text-3xl font-bold">{{ $topState->name ?? 'N/A' }}</p>
            <p class="text-emerald-100 text-sm mt-2">{{ $topState->startups_count ?? 0 }} total startups</p>
        </div>

        {{-- Peak Year --}}
        <div class="group bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6 text-white shadow-xl shadow-amber-500/20 hover:shadow-2xl hover:shadow-amber-500/30 transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">📈</div>
                <h3 class="font-semibold">Peak Funding Year</h3>
            </div>
            <p class="text-3xl font-bold">{{ $peakYear->founded_year ?? 'N/A' }}</p>
            <p class="text-amber-100 text-sm mt-2">₹{{ number_format(($peakYear->total ?? 0) / 10000000, 1) }}Cr raised</p>
        </div>

        {{-- Average Funding --}}
        <div class="group bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl p-6 text-white shadow-xl shadow-rose-500/20 hover:shadow-2xl hover:shadow-rose-500/30 transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">💰</div>
                <h3 class="font-semibold">Average Funding</h3>
            </div>
            <p class="text-3xl font-bold">₹{{ number_format($avgFunding / 100000, 1) }}L</p>
            <p class="text-rose-100 text-sm mt-2">Per startup average</p>
        </div>

        {{-- Richest Sector --}}
        <div class="group bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl p-6 text-white shadow-xl shadow-cyan-500/20 hover:shadow-2xl hover:shadow-cyan-500/30 transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">💎</div>
                <h3 class="font-semibold">Highest Avg Funding Sector</h3>
            </div>
            <p class="text-3xl font-bold">{{ $richestSector->name ?? 'N/A' }}</p>
            <p class="text-cyan-100 text-sm mt-2">₹{{ number_format(($richestSector->avg_funding ?? 0) / 100000, 1) }}L average</p>
        </div>

        {{-- Active Ratio --}}
        <div class="group bg-gradient-to-br from-purple-500 to-fuchsia-600 rounded-2xl p-6 text-white shadow-xl shadow-purple-500/20 hover:shadow-2xl hover:shadow-purple-500/30 transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">⚡</div>
                <h3 class="font-semibold">Active Startup Ratio</h3>
            </div>
            <p class="text-3xl font-bold">{{ $activeRatio }}%</p>
            <p class="text-purple-100 text-sm mt-2">Startups currently active</p>
        </div>
    </div>
</div>
@endsection
