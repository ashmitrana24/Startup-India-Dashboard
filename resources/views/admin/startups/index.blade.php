@extends('layouts.app')
@section('title', 'Manage Startups')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Manage Startups</h1>
        <a href="{{ route('admin.startups.create') }}" class="px-4 py-2 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25">+ Add Startup</a>
    </div>
    <form class="flex gap-3" method="GET">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search startups..." class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
        <button class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium">Search</button>
    </form>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-slate-800/50">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Sector</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">State</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Funding</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Year</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
                @foreach($startups as $s)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50">
                    <td class="px-6 py-4 font-medium">{{ $s->name }}</td>
                    <td class="px-6 py-4">{{ $s->sector->name }}</td>
                    <td class="px-6 py-4">{{ $s->state->name }}</td>
                    <td class="px-6 py-4 text-emerald-600 dark:text-emerald-400 font-semibold">₹{{ number_format($s->funding_amount/100000,1) }}L</td>
                    <td class="px-6 py-4">{{ $s->founded_year }}</td>
                    <td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs font-medium {{ $s->status==='active' ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400' : 'bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-slate-400' }}">{{ ucfirst($s->status) }}</span></td>
                    <td class="px-6 py-4 flex gap-2">
                        <a href="{{ route('admin.startups.edit', $s) }}" class="text-indigo-600 dark:text-indigo-400 text-xs font-medium hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.startups.destroy', $s) }}" onsubmit="return confirm('Delete this startup?')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 dark:text-rose-400 text-xs font-medium hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $startups->links() }}</div>
</div>
@endsection
