@extends('layouts.app')
@section('title', 'Upload CSV')
@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold">📤 Upload CSV Data</h1>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-gray-200 dark:border-slate-800 space-y-5">
        <div class="bg-indigo-50 dark:bg-indigo-500/10 rounded-xl p-4 text-sm text-indigo-700 dark:text-indigo-400">
            <p class="font-semibold mb-1">CSV Format Required:</p>
            <code class="text-xs">name, sector, state, funding_amount, founded_year, status</code>
        </div>
        <form method="POST" action="{{ route('admin.upload.process') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-2">Select CSV File</label>
                <input type="file" name="csv_file" accept=".csv,.txt" required class="w-full px-4 py-2 bg-gray-100 dark:bg-slate-800 border-0 rounded-xl text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-500/10 dark:file:text-indigo-400 file:text-xs file:font-medium">
                @error('csv_file')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-violet-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25">Upload & Import</button>
        </form>

        @if(session('upload_errors'))
        <div class="bg-rose-50 dark:bg-rose-500/10 rounded-xl p-4 text-sm">
            <p class="font-semibold text-rose-700 dark:text-rose-400 mb-2">Upload Errors:</p>
            <ul class="text-xs text-rose-600 dark:text-rose-400 space-y-1">
                @foreach(session('upload_errors') as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
@endsection
