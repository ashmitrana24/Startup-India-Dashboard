@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 dark:from-rose-400 dark:to-pink-400 bg-clip-text text-transparent">⚙️ Admin Panel</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $totalStartups }}</p>
            <p class="text-sm text-gray-500 mt-1">Startups</p>
            <a href="{{ route('admin.startups.index') }}" class="inline-block mt-3 text-xs text-indigo-600 dark:text-indigo-400 font-medium hover:underline">Manage →</a>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $totalSectors }}</p>
            <p class="text-sm text-gray-500 mt-1">Sectors</p>
            <a href="{{ route('admin.sectors.index') }}" class="inline-block mt-3 text-xs text-emerald-600 dark:text-emerald-400 font-medium hover:underline">Manage →</a>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800">
            <p class="text-3xl font-bold text-amber-600 dark:text-amber-400">{{ $totalStates }}</p>
            <p class="text-sm text-gray-500 mt-1">States</p>
            <a href="{{ route('admin.states.index') }}" class="inline-block mt-3 text-xs text-amber-600 dark:text-amber-400 font-medium hover:underline">Manage →</a>
        </div>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('admin.startups.create') }}" class="px-4 py-2 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25 hover:shadow-xl transition-all">+ Add Startup</a>
        <a href="{{ route('admin.upload') }}" class="px-4 py-2 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-xl text-sm font-medium hover:bg-gray-50 dark:hover:bg-slate-700 transition-all">📤 Upload CSV</a>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-800 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-slate-800"><h3 class="font-semibold">Recent Startups</h3></div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-slate-800/50">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Sector</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">State</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
                @foreach($recentStartups as $s)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50">
                    <td class="px-6 py-4 font-medium">{{ $s->name }}</td>
                    <td class="px-6 py-4">{{ $s->sector->name }}</td>
                    <td class="px-6 py-4">{{ $s->state->name }}</td>
                    <td class="px-6 py-4"><a href="{{ route('admin.startups.edit', $s) }}" class="text-indigo-600 dark:text-indigo-400 text-xs font-medium hover:underline">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
