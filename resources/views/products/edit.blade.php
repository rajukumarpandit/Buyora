@extends('layouts.admin')

@section('title', 'Edit Product - Emoce Admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">Edit Product</h1>
            <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 mt-1">Modify product details, manage variants, and audit stock levels.</p>
        </div>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')

        <!-- Left Column: Forms -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tabs Nav -->
            <div class="flex border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-[#161925] p-2 rounded-xl shadow-sm gap-2 overflow-x-auto">
                <button type="button" data-tab="general" class="tab-btn flex-1 py-2 px-3 text-center text-sm font-bold rounded-lg text-indigo-600 dark:text-indigo-400 bg-indigo-50/50 dark:bg-indigo-950/20 transition-all cursor-pointer whitespace-nowrap">
                    General Info
                </button>
                <button type="button" data-tab="inventory" id="inventoryTabBtn" class="tab-btn flex-1 py-2 px-3 text-center text-sm font-semibold rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all cursor-pointer whitespace-nowrap">
                    Price & Stock
                </button>
                <button type="button" data-tab="variations" id="variationsTabBtn" class="tab-btn flex-1 py-2 px-3 text-center text-sm font-semibold rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all cursor-pointer whitespace-nowrap {{ $product->type === 'variable' ? '' : 'hidden' }}">
                    Variations
                </button>
                <button type="button" data-tab="history" class="tab-btn flex-1 py-2 px-3 text-center text-sm font-semibold rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all cursor-pointer whitespace-nowrap">
                    Inventory Audit Log
                </button>
            </div>

            <!-- Tab Content: General -->
            <div id="tab-general" class="tab-content bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6">
                <div class="space-y-2">
                    <label for="name" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Product Name</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $product->name) }}" placeholder="e.g. Nike Sneakers" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                    @error('name')
                        <p class="text-xs text-red-500 font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="short_description" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Short Summary</label>
                    <textarea name="short_description" id="short_description" rows="3" placeholder="Brief outline..." class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">{{ old('short_description', $product->short_description) }}</textarea>
                </div>

                <div class="space-y-2">
                    <label for="description" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Full Specification Description</label>
                    <textarea name="description" id="description" rows="8" placeholder="Complete specifications..." class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Tab Content: Price & Inventory -->
            <div id="tab-inventory" class="tab-content bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6 hidden">
                <div class="space-y-2">
                    <label for="type" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Product Type</label>
                    <select name="type" id="type" class="w-full select2-status" required>
                        <option value="simple" {{ old('type', $product->type) === 'simple' ? 'selected' : '' }}>Simple Product</option>
                        <option value="variable" {{ old('type', $product->type) === 'variable' ? 'selected' : '' }}>Variable Product</option>
                    </select>
                </div>

                <!-- Simple Product Fields -->
                <div id="simpleProductFields" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="space-y-2">
                            <label for="price" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Selling Price ($)</label>
                            <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                        </div>
                        <div class="space-y-2">
                            <label for="compare_at_price" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Compare-at Price ($)</label>
                            <input type="number" step="0.01" name="compare_at_price" id="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                        </div>
                        <div class="space-y-2">
                            <label for="cost_price" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Cost Price ($)</label>
                            <input type="number" step="0.01" name="cost_price" id="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="space-y-2">
                            <label for="sku" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">SKU Code</label>
                            <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                            @error('sku')
                                <p class="text-xs text-red-500 font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="space-y-2">
                            <label for="quantity" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Stock Quantity</label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $product->quantity) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                        </div>
                        <div class="space-y-2">
                            <label for="low_stock_threshold" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Low Stock Threshold</label>
                            <input type="number" name="low_stock_threshold" id="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" class="w-full px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50 dark:bg-slate-900/50 text-slate-900 dark:text-white outline-none focus:border-indigo-500 transition-colors font-semibold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="stock_status" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Stock Status</label>
                            <select name="stock_status" id="stock_status" class="w-full select2-status">
                                <option value="in_stock" {{ old('stock_status', $product->stock_status) === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                <option value="out_of_stock" {{ old('stock_status', $product->stock_status) === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                <option value="on_backorder" {{ old('stock_status', $product->stock_status) === 'on_backorder' ? 'selected' : '' }}>On Backorder</option>
                            </select>
                        </div>
                        <div class="flex items-center h-full pt-6">
                            <label class="relative inline-flex items-center cursor-pointer select-none">
                                <input type="checkbox" name="track_quantity" value="1" {{ $product->track_quantity ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 dark:bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                <span class="ml-3 text-sm font-semibold text-slate-700 dark:text-slate-300">Track inventory level</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Variable Products Attributes selector -->
                <div id="variableProductFields" class="space-y-6 hidden">
                    <div class="border-t border-slate-100 dark:border-slate-800 pt-6">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-3">Variation Setup</h3>
                        <p class="text-xs font-semibold text-slate-500 mb-4">Select attributes to generate variations combination rows.</p>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($attributes as $attr)
                            @php
                                $hasAttr = in_array($attr->id, $product->attributes->pluck('id')->toArray());
                            @endphp
                            <div class="p-4 border border-slate-200 dark:border-slate-800 rounded-xl bg-slate-50/50 dark:bg-slate-900/30">
                                <label class="flex items-center gap-2 font-bold text-slate-900 dark:text-white text-sm">
                                    <input type="checkbox" name="attribute_ids[]" value="{{ $attr->id }}" {{ $hasAttr ? 'checked' : '' }} class="attribute-checkbox rounded text-indigo-600 border-slate-300 cursor-pointer" data-id="{{ $attr->id }}" data-name="{{ $attr->name }}">
                                    {{ $attr->name }}
                                </label>
                                <div class="mt-2 flex flex-wrap gap-1.5 pl-5">
                                    @foreach($attr->values as $val)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50/50 dark:bg-indigo-950/20 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/30 select-none">
                                        {{ $val->value }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="mt-5 flex justify-end">
                            <button type="button" id="generateVariantsBtn" class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 dark:bg-indigo-950/20 dark:hover:bg-indigo-950/40 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/30 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                Generate/Regenerate Variations
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Content: Variations -->
            <div id="tab-variations" class="tab-content bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6 hidden">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Product Variants Grid</h3>
                    <button type="button" id="clearVariantsBtn" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Clear Grid</button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider select-none">
                                <th class="py-2 px-3">Variant Combination</th>
                                <th class="py-2 px-3 w-32">SKU</th>
                                <th class="py-2 px-3 w-28">Price ($)*</th>
                                <th class="py-2 px-3 w-28">Compare At ($)</th>
                                <th class="py-2 px-3 w-24">Quantity*</th>
                                <th class="py-2 px-3 w-20">Threshold</th>
                            </tr>
                        </thead>
                        <tbody id="variantsGridBody" class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold">
                            @if($product->type === 'variable' && $product->variants->count() > 0)
                                @foreach($product->variants as $index => $variant)
                                @php
                                    $title = implode(' / ', array_values($variant->attribute_values));
                                @endphp
                                <tr class="border-b border-slate-100 dark:border-slate-800/50 hover:bg-slate-50/50 dark:hover:bg-slate-800/10 transition-colors">
                                    <td class="py-3 px-3">
                                        <span class="font-bold text-slate-900 dark:text-white">{{ $title }}</span>
                                        <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                                        <input type="hidden" name="variants[{{ $index }}][attribute_values]" value='@json($variant->attribute_values)'>
                                    </td>
                                    <td class="py-3 px-3">
                                        <input type="text" name="variants[{{ $index }}][sku]" value="{{ $variant->sku }}" placeholder="SKU" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                                    </td>
                                    <td class="py-3 px-3">
                                        <input type="number" step="0.01" name="variants[{{ $index }}][price]" required value="{{ $variant->price }}" placeholder="Price" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                                    </td>
                                    <td class="py-3 px-3">
                                        <input type="number" step="0.01" name="variants[{{ $index }}][compare_at_price]" value="{{ $variant->compare_at_price }}" placeholder="Compare At" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                                    </td>
                                    <td class="py-3 px-3">
                                        <input type="number" name="variants[{{ $index }}][quantity]" required value="{{ $variant->quantity }}" placeholder="Qty" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                                    </td>
                                    <td class="py-3 px-3">
                                        <input type="number" name="variants[{{ $index }}][low_stock_threshold]" value="{{ $variant->low_stock_threshold }}" placeholder="Alert" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">No variations generated yet. Click 'Generate Variations' under Price & Stock.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Content: Inventory Log History -->
            <div id="tab-history" class="tab-content bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6 hidden">
                <div class="border-b border-slate-100 dark:border-slate-800 pb-3">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Stock Adjustment History</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider select-none">
                                <th class="py-2.5 px-4 w-32">Date & Time</th>
                                <th class="py-2.5 px-4 w-36">Variant</th>
                                <th class="py-2.5 px-4 w-28 text-center">Type</th>
                                <th class="py-2.5 px-4 w-24 text-center">Adjustment</th>
                                <th class="py-2.5 px-4 w-24 text-center">New Balance</th>
                                <th class="py-2.5 px-4">Note / Memo</th>
                                <th class="py-2.5 px-4">Done By</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold text-slate-700 dark:text-slate-300">
                            @forelse($product->inventoryLogs->sortByDesc('id') as $log)
                                @php
                                    $varTitle = $log->variant ? implode(' / ', array_values($log->variant->attribute_values)) : 'Base Simple Product';
                                    $typeBg = $log->type === 'in' 
                                        ? 'bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/30' 
                                        : ($log->type === 'out' 
                                            ? 'bg-rose-100 dark:bg-rose-955/40 text-rose-800 dark:text-rose-455 border border-rose-200 dark:border-rose-900/30' 
                                            : 'bg-indigo-150/10 dark:bg-indigo-950/10 text-indigo-700 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/30');
                                    
                                    $deltaSign = $log->quantity > 0 ? '+' . $log->quantity : $log->quantity;
                                @endphp
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10 transition-colors">
                                    <td class="py-3 px-4 text-xs text-slate-400">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                    <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">{{ $varTitle }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $typeBg }}">{{ $log->type }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-center font-bold text-slate-900 dark:text-white">{{ $deltaSign }}</td>
                                    <td class="py-3 px-4 text-center font-bold text-emerald-600 dark:text-emerald-400">{{ $log->balance }}</td>
                                    <td class="py-3 px-4 font-normal text-slate-500 dark:text-slate-400">{{ $log->note ?? 'Stock updated' }}</td>
                                    <td class="py-3 px-4">{{ $log->creator->name ?? 'System' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">No stock adjustment entries found for this product.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Sidebar Organization -->
        <div class="space-y-6">
            <!-- Organization Card -->
            <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider border-b border-slate-100 dark:border-slate-800 pb-3">Organization</h3>

                <!-- Category -->
                <div class="space-y-2">
                    <label for="category_id" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Category</label>
                    <select name="category_id" id="category_id" class="w-full select2-status">
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Brand -->
                <div class="space-y-2">
                    <label for="brand_id" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Brand</label>
                    <select name="brand_id" id="brand_id" class="w-full select2-status">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tax Profile -->
                <div class="space-y-2">
                    <label for="tax_id" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Tax Profile</label>
                    <select name="tax_id" id="tax_id" class="w-full select2-status">
                        <option value="">Select Tax Profile</option>
                        @foreach($taxes as $tax)
                            <option value="{{ $tax->id }}" {{ $product->tax_id == $tax->id ? 'selected' : '' }}>{{ $tax->name }} ({{ $tax->rate }}%)</option>
                        @endforeach
                    </select>
                </div>

                <!-- Commission Profile -->
                <div class="space-y-2">
                    <label for="commission_id" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Commission Profile</label>
                    <select name="commission_id" id="commission_id" class="w-full select2-status">
                        <option value="">Select Commission Profile</option>
                        @foreach($commissions as $comm)
                            <option value="{{ $comm->id }}" {{ $product->commission_id == $comm->id ? 'selected' : '' }}>{{ $comm->name }}</option>
                        @endforeach
                    </select>
                </div>

                @php
                    $selectedTags = $product->tags ? $product->tags->pluck('id')->toArray() : [];
                    $selectedRelatedProducts = $product->relatedProducts ? $product->relatedProducts->pluck('id')->toArray() : [];
                @endphp

                <!-- Tags -->
                <div class="space-y-2">
                    <label for="tag_ids" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Tags</label>
                    <select name="tag_ids[]" id="tag_ids" class="w-full select2-multi" multiple>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'selected' : '' }}>{{ $tag->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Related Products -->
                <div class="space-y-2">
                    <label for="related_product_ids" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Related Products (Upsell)</label>
                    <select name="related_product_ids[]" id="related_product_ids" class="w-full select2-multi" multiple>
                        @foreach($allProducts as $p)
                            <option value="{{ $p->id }}" {{ in_array($p->id, $selectedRelatedProducts) ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div class="space-y-2">
                    <label for="status" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider block">Publish Status</label>
                    <select name="status" id="status" class="w-full select2-status" required>
                        <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="draft" {{ $product->status === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <!-- Featured -->
                <div class="flex items-center pt-2">
                    <label class="relative inline-flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 dark:bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        <span class="ml-3 text-sm font-semibold text-slate-700 dark:text-slate-300">Mark as Featured Product</span>
                    </label>
                </div>
            </div>

            <!-- Media Card -->
            <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 space-y-6">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider border-b border-slate-100 dark:border-slate-800 pb-3">Product Media</h3>

                <!-- Thumbnail -->
                <div class="space-y-2">
                    <label for="image" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Main Thumbnail</label>
                    @if($product->image)
                        <div class="relative w-24 h-24 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-800 shadow-sm mb-2">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Preview" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 dark:file:bg-indigo-950/20 dark:file:text-indigo-400 cursor-pointer">
                </div>

                <!-- Gallery -->
                <div class="space-y-2">
                    <label for="images" class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gallery Images</label>
                    @if($product->images && count($product->images) > 0)
                        <div class="flex flex-wrap gap-2 mb-2">
                            @foreach($product->images as $img)
                                <div class="relative w-12 h-12 rounded border border-slate-200 dark:border-slate-800 overflow-hidden">
                                    <img src="{{ asset('storage/' . $img) }}" alt="Gallery" class="w-full h-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="images[]" id="images" accept="image/*" multiple class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 dark:file:bg-indigo-950/20 dark:file:text-indigo-400 cursor-pointer">
                </div>
            </div>

            <!-- Form Save Actions -->
            <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 flex flex-col gap-3">
                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">
                    Update Product
                </button>
                <a href="{{ route('products.index') }}" class="w-full py-3 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 rounded-xl text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer text-center">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tab switching logic
        const tabs = document.querySelectorAll('.tab-btn');
        const contents = document.querySelectorAll('.tab-content');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-tab');
                
                tabs.forEach(t => {
                    t.classList.remove('text-indigo-600', 'dark:text-indigo-400', 'bg-indigo-50/50', 'dark:bg-indigo-950/20');
                    t.classList.add('text-slate-600', 'dark:text-slate-400');
                });
                tab.classList.remove('text-slate-600', 'dark:text-slate-400');
                tab.classList.add('text-indigo-600', 'dark:text-indigo-400', 'bg-indigo-50/50', 'dark:bg-indigo-950/20');

                contents.forEach(c => {
                    if (c.id === `tab-${target}`) {
                        c.classList.remove('hidden');
                    } else {
                        c.classList.add('hidden');
                    }
                });
            });
        });

        // Product type dynamic field toggle
        const typeSelect = document.getElementById('type');
        const simpleFields = document.getElementById('simpleProductFields');
        const variableFields = document.getElementById('variableProductFields');
        const variationsTabBtn = document.getElementById('variationsTabBtn');

        function toggleProductType() {
            const val = typeSelect.value;
            if (val === 'simple') {
                simpleFields.classList.remove('hidden');
                variableFields.classList.add('hidden');
                variationsTabBtn.classList.add('hidden');
            } else {
                simpleFields.classList.add('hidden');
                variableFields.toggleAttribute;
                variableFields.classList.remove('hidden');
                variationsTabBtn.classList.remove('hidden');
            }
        }

        typeSelect.addEventListener('change', toggleProductType);
        toggleProductType();

        // Variations generator logic
        const generateVariantsBtn = document.getElementById('generateVariantsBtn');
        const variantsGridBody = document.getElementById('variantsGridBody');
        const clearVariantsBtn = document.getElementById('clearVariantsBtn');

        // Retrieve pre-populated attributes JSON from database
        const attributesData = @json($attributes);

        generateVariantsBtn.addEventListener('click', function() {
            const checkedCheckboxes = document.querySelectorAll('.attribute-checkbox:checked');
            if (checkedCheckboxes.length === 0) {
                alert('Please select at least one attribute to generate variations.');
                return;
            }

            let sets = [];
            let names = [];

            checkedCheckboxes.forEach(cb => {
                const attrId = parseInt(cb.getAttribute('data-id'));
                const attrName = cb.getAttribute('data-name');
                const matchedAttr = attributesData.find(a => a.id === attrId);
                
                if (matchedAttr && matchedAttr.values.length > 0) {
                    names.push(attrName);
                    sets.push(matchedAttr.values.map(v => v.value));
                }
            });

            if (sets.length === 0) {
                alert('Selected attributes have no values configured.');
                return;
            }

            // Cross-join combinations
            const cartesian = (...a) => a.reduce((a, b) => a.flatMap(d => b.map(e => [d, e].flat())));
            const combinations = sets.length > 1 ? cartesian(...sets) : sets[0].map(v => [v]);

            // Clear variations grid
            variantsGridBody.innerHTML = '';

            combinations.forEach((combo, index) => {
                const title = combo.join(' / ');
                const row = document.createElement('tr');
                row.className = 'border-b border-slate-100 dark:border-slate-800/50 hover:bg-slate-50/50 dark:hover:bg-slate-800/10 transition-colors';

                let attributeValuesMapping = {};
                names.forEach((name, i) => {
                    attributeValuesMapping[name] = combo[i];
                });

                row.innerHTML = `
                    <td class="py-3 px-3">
                        <span class="font-bold text-slate-900 dark:text-white">${title}</span>
                        <input type="hidden" name="variants[${index}][attribute_values]" value='${JSON.stringify(attributeValuesMapping)}'>
                    </td>
                    <td class="py-3 px-3">
                        <input type="text" name="variants[${index}][sku]" placeholder="SKU" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                    </td>
                    <td class="py-3 px-3">
                        <input type="number" step="0.01" name="variants[${index}][price]" required placeholder="Price" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                    </td>
                    <td class="py-3 px-3">
                        <input type="number" step="0.01" name="variants[${index}][compare_at_price]" placeholder="Compare At" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500">
                    </td>
                    <td class="py-3 px-3">
                        <input type="number" name="variants[${index}][quantity]" required placeholder="Qty" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500" value="0">
                    </td>
                    <td class="py-3 px-3">
                        <input type="number" name="variants[${index}][low_stock_threshold]" placeholder="Alert" class="w-full px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded bg-slate-50 dark:bg-slate-900 text-xs font-semibold outline-none focus:border-indigo-500" value="2">
                    </td>
                `;
                variantsGridBody.appendChild(row);
            });

            // Switch view immediately to Variations tab to let user see grid
            document.querySelector('[data-tab="variations"]').click();
        });

        clearVariantsBtn.addEventListener('click', function() {
            variantsGridBody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-400">No variations generated yet. Click 'Generate Variations' under Price & Stock.</td>
                </tr>
            `;
        });
    });

    $(document).ready(function() {
        $('.select2-status').select2({
            width: '100%',
            minimumResultsForSearch: Infinity
        });
        
        $('.select2-multi').select2({
            width: '100%',
            placeholder: 'Select items'
        });
    });
</script>
@endpush
