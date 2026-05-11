@extends('layouts.app')
@section('title', 'Manage Sectors')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold">Manage Sectors</h1>
    <form method="POST" action="{{ route('admin.sectors.store') }}" class="flex gap-3">
        @csrf
        <input type="text" name="name" placeholder="New sector name..." required class="flex-1 px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
        <button class="px-4 py-2 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25">Add Sector</button>
    </form>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-800 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-slate-800/50">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Name</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Startups</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-slate-800">
                @foreach($sectors as $sector)
                <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/50">
                    <td class="px-6 py-4 font-medium">{{ $sector->name }}</td>
                    <td class="px-6 py-4">{{ $sector->startups_count }}</td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.sectors.destroy', $sector) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 dark:text-rose-400 text-xs font-medium hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
