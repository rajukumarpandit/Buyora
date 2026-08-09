@extends('layouts.admin')

@section('title', 'Add Tag - Emoce Admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Add Tag</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('tags.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Tags</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Add Tag</span>
            </nav>
        </div>
        <a href="{{ route('tags.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Back
        </a>
    </div>

    <!-- Error Validation -->
    @if ($errors->any())
        <div class="p-4 text-sm text-red-800 rounded-xl bg-red-50 dark:bg-red-950/20 dark:text-red-400 border border-red-200 dark:border-red-900/50 shadow-sm animate-fade-in" role="alert">
            <ul class="list-disc list-inside space-y-1 font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Container -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-8">
        <form action="{{ route('tags.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Tag Name -->
            <div class="space-y-2">
                <label for="name" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tag Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="e.g. Summer Collection" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
            </div>

            <!-- Tag Slug -->
            <div class="space-y-2">
                <label for="slug" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tag Slug (Optional)</label>
                <input type="text" name="slug" id="slug" value="{{ old('slug') }}" placeholder="e.g. summer-collection" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                <p class="text-xs text-slate-500 mt-1">Leave empty to auto-generate from name.</p>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('tags.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">Save Tag</button>
            </div>
        </form>
    </div>
</div>
@endsection
