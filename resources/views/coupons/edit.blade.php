@extends('layouts.admin')

@section('title', 'Edit Coupon - Emoce Admin')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Edit Coupon</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('coupons.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Coupons</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Edit Coupon</span>
            </nav>
        </div>
        <a href="{{ route('coupons.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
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
        <form action="{{ route('coupons.update', $coupon->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Coupon Code -->
            <div class="space-y-2">
                <label for="code" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Coupon Code</label>
                <input type="text" name="code" id="code" value="{{ old('code', $coupon->code) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold uppercase">
                <p class="text-xs text-slate-500 mt-1">Leave empty to keep the original code ({{ $coupon->code }}).</p>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label for="description" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Description (Optional)</label>
                <textarea name="description" id="description" rows="2" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors">{{ old('description', $coupon->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Type -->
                <div class="space-y-2">
                    <label for="type" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Discount Type</label>
                    <select name="type" id="type" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold" required>
                        <option value="percentage" {{ old('type', $coupon->type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                    </select>
                </div>
                
                <!-- Value -->
                <div class="space-y-2">
                    <label for="value" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Discount Value</label>
                    <input type="number" name="value" id="value" step="0.01" min="0" required value="{{ old('value', rtrim(rtrim($coupon->value, '0'), '.')) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Min Spend -->
                <div class="space-y-2">
                    <label for="min_spend" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Minimum Spend</label>
                    <input type="number" name="min_spend" id="min_spend" step="0.01" min="0" value="{{ old('min_spend', $coupon->min_spend ? rtrim(rtrim($coupon->min_spend, '0'), '.') : '') }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                </div>
                
                <!-- Max Spend -->
                <div class="space-y-2">
                    <label for="max_spend" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Maximum Spend</label>
                    <input type="number" name="max_spend" id="max_spend" step="0.01" min="0" value="{{ old('max_spend', $coupon->max_spend ? rtrim(rtrim($coupon->max_spend, '0'), '.') : '') }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Usage Limit -->
                <div class="space-y-2">
                    <label for="usage_limit" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Usage Limit</label>
                    <input type="number" name="usage_limit" id="usage_limit" min="1" value="{{ old('usage_limit', $coupon->usage_limit) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                </div>
                
                <!-- Usage Limit Per User -->
                <div class="space-y-2">
                    <label for="usage_limit_per_user" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Usage Limit Per User</label>
                    <input type="number" name="usage_limit_per_user" id="usage_limit_per_user" min="1" value="{{ old('usage_limit_per_user', $coupon->usage_limit_per_user) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Start Date -->
                <div class="space-y-2">
                    <label for="start_date" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $coupon->start_date ? \Carbon\Carbon::parse($coupon->start_date)->format('Y-m-d') : '') }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                </div>
                
                <!-- End Date -->
                <div class="space-y-2">
                    <label for="end_date" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">End Date</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $coupon->end_date ? \Carbon\Carbon::parse($coupon->end_date)->format('Y-m-d') : '') }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                </div>
            </div>

            <!-- Active Status (Checkbox) -->
            <div class="flex items-center pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }} class="w-4.5 h-4.5 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                <label for="is_active" class="ml-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 select-none">Coupon is Active</label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('coupons.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">Update Coupon</button>
            </div>
        </form>
    </div>
</div>
@endsection
