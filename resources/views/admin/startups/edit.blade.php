@extends('layouts.app')
@section('title', 'Edit Startup')
@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold">Edit Startup: {{ $startup->name }}</h1>
    <form method="POST" action="{{ route('admin.startups.update', $startup) }}" class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $startup->name) }}" required class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
            @error('name')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Sector</label>
                <select name="sector_id" required class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                    @foreach($sectors as $sector)<option value="{{ $sector->id }}" {{ old('sector_id',$startup->sector_id)==$sector->id?'selected':'' }}>{{ $sector->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">State</label>
                <select name="state_id" required class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                    @foreach($states as $state)<option value="{{ $state->id }}" {{ old('state_id',$startup->state_id)==$state->id?'selected':'' }}>{{ $state->name }}</option>@endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Funding Amount (₹)</label>
                <input type="number" name="funding_amount" value="{{ old('funding_amount', $startup->funding_amount) }}" min="0" step="0.01" required class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Founded Year</label>
                <input type="number" name="founded_year" value="{{ old('founded_year', $startup->founded_year) }}" min="2000" max="{{ date('Y') }}" required class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">
                <option value="active" {{ old('status',$startup->status)==='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ old('status',$startup->status)==='inactive'?'selected':'' }}>Inactive</option>
            </select>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25">Update Startup</button>
            <a href="{{ route('admin.startups.index') }}" class="px-6 py-2 bg-gray-100 dark:bg-slate-800 rounded-xl text-sm font-medium">Cancel</a>
        </div>
    </form>
</div>
@endsection
