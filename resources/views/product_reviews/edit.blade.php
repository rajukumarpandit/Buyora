@extends('layouts.admin')

@section('title', 'Edit Review - Emoce Admin')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        background-color: transparent !important;
        border-color: #cbd5e1 !important;
        height: 42px !important;
        border-radius: 12px !important;
        display: flex;
        align-items: center;
    }
    .dark .select2-container--default .select2-selection--single {
        border-color: #1e293b !important;
        background-color: rgba(15, 23, 42, 0.5) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-weight: 600;
        padding-left: 16px !important;
    }
    .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #f8fafc !important;
    }
    .select2-dropdown {
        border-radius: 12px !important;
        border-color: #cbd5e1 !important;
    }
    .dark .select2-dropdown {
        background-color: #161925 !important;
        border-color: #1e293b !important;
    }
    .select2-results__option {
        padding: 8px 16px !important;
        font-weight: 600;
    }
    .dark .select2-results__option {
        color: #94a3b8 !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #4f46e5 !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Edit Review</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('product-reviews.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Reviews</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Edit Review</span>
            </nav>
        </div>
        <a href="{{ route('product-reviews.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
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
        <form action="{{ route('product-reviews.update', $review->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Product -->
                <div class="space-y-2">
                    <label for="product_id" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Product</label>
                    <select name="product_id" id="product_id" class="w-full select2-dropdowns" required>
                        <option value="">Select a product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id', $review->product_id) == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- User -->
                <div class="space-y-2">
                    <label for="user_id" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Customer</label>
                    <select name="user_id" id="user_id" class="w-full select2-dropdowns" required>
                        <option value="">Select a customer</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $review->user_id) == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Rating -->
            <div class="space-y-2">
                <label for="rating" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Rating (1-5)</label>
                <input type="number" name="rating" id="rating" min="1" max="5" required value="{{ old('rating', $review->rating) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
            </div>

            <!-- Comment -->
            <div class="space-y-2">
                <label for="comment" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Comment</label>
                <textarea name="comment" id="comment" rows="4" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors">{{ old('comment', $review->comment) }}</textarea>
            </div>

            <!-- Approval Status (Checkbox) -->
            <div class="flex items-center pt-2">
                <input type="checkbox" name="is_approved" id="is_approved" value="1" {{ old('is_approved', $review->is_approved) ? 'checked' : '' }} class="w-4.5 h-4.5 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                <label for="is_approved" class="ml-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 select-none">Review is Approved</label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('product-reviews.index') }}" class="px-5 py-2.5 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center">Cancel</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">Update Review</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2-dropdowns').select2({
            width: '100%'
        });
    });
</script>
@endpush
