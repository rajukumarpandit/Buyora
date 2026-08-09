@extends('layouts.admin')

@section('title', 'Edit Commission Profile - Emoce Admin')

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Premium dark mode styling for Select2 */
    .select2-container--default .select2-selection--single {
        background-color: transparent !important;
        border-color: #cbd5e1 !important;
        height: 42px !important;
        border-radius: 12px !important;
        display: flex;
        align-items: center;
        transition: border-color 0.15s ease-in-out;
    }
    .dark .select2-container--default .select2-selection--single {
        border-color: #1e293b !important;
        background-color: rgba(15, 23, 42, 0.5) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-weight: 600;
        padding-left: 16px !important;
        font-size: 14px;
    }
    .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #f8fafc !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 12px !important;
    }
    .select2-dropdown {
        border-radius: 12px !important;
        border-color: #cbd5e1 !important;
        box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1) !important;
        overflow: hidden;
    }
    .dark .select2-dropdown {
        background-color: #161925 !important;
        border-color: #1e293b !important;
    }
    .select2-results__option {
        padding: 8px 16px !important;
        font-weight: 600;
        font-size: 14px;
    }
    .dark .select2-results__option {
        color: #94a3b8 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #4f46e5 !important;
        color: white !important;
    }
    .dark .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #1e293b !important;
        color: white !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Edit Commission Profile</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('commissions.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Commissions</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Edit Commission</span>
            </nav>
        </div>
        <a href="{{ route('commissions.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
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
        <form action="{{ route('commissions.update', $commission->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="space-y-2">
                <label for="name" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Commission Profile Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $commission->name) }}" placeholder="e.g. Standard Electronics 5%" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 dark:focus:border-indigo-500 transition-colors font-semibold">
            </div>

            <!-- Rate -->
            <div class="space-y-2">
                <label for="rate" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Rate</label>
                <input type="number" step="0.01" min="0" name="rate" id="rate" required value="{{ old('rate', $commission->rate) }}" placeholder="e.g. 5.00" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 dark:focus:border-indigo-500 transition-colors font-semibold">
            </div>

            <!-- Type (Select2) -->
            <div class="space-y-2">
                <label for="type" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Type</label>
                <select name="type" id="type" class="w-full select2-type" required>
                    <option value="percent" {{ old('type', $commission->type) === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                    <option value="flat" {{ old('type', $commission->type) === 'flat' ? 'selected' : '' }}>Flat Amount</option>
                </select>
            </div>

            <!-- Status (Select2) -->
            <div class="space-y-2">
                <label for="status" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Status</label>
                <select name="status" id="status" class="w-full select2-status" required>
                    <option value="active" {{ old('status', $commission->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $commission->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('commissions.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-350 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">Update Commission</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2-status, .select2-type').select2({
            minimumResultsForSearch: Infinity,
            width: '100%'
        });
    });
</script>
@endpush
