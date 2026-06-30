@extends('layouts.admin')

@section('title', 'Category List - Emoce Admin')

@section('content')
<div class="space-y-6 animate-fade-in">
    <!-- Breadcrumb & Page Actions -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Categories</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <span class="hover:text-indigo-600 dark:hover:text-indigo-400">Dashboard</span>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Category List</span>
            </nav>
        </div>
        <div class="flex items-center gap-3">
            <a href="/" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back
            </a>
            <button class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Category
            </button>
        </div>
    </div>

    <!-- Categories list Card -->
    <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-150 dark:border-slate-800 shrink-0">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Categories list</h2>
        </div>

        <!-- Toolbar controls -->
        <div class="p-6 border-b border-slate-100 dark:border-slate-800/80 flex flex-col gap-4 md:flex-row md:items-center md:justify-between shrink-0">
            <!-- Left: entries count and buttons -->
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 font-medium">
                    <span>Show</span>
                    <select class="px-2 py-1.5 border border-slate-200 dark:border-slate-800 rounded-lg bg-white dark:bg-[#1e2235] text-slate-800 dark:text-slate-200 outline-none">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <span>entries</span>
                </div>

                <!-- Export and Utility Buttons -->
                <div class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-white">
                    <button class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm transition-colors cursor-pointer">Excel</button>
                    <button class="px-3.5 py-2 bg-cyan-600 hover:bg-cyan-700 rounded-lg shadow-sm transition-colors cursor-pointer">CSV</button>
                    <button class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 rounded-lg shadow-sm transition-colors cursor-pointer">PDF</button>
                    <button class="px-3.5 py-2 bg-slate-500 hover:bg-slate-650 rounded-lg shadow-sm transition-colors cursor-pointer">Print</button>
                    <button class="px-3.5 py-2 bg-slate-700 dark:bg-slate-800 hover:bg-slate-800 rounded-lg shadow-sm transition-colors flex items-center gap-1 cursor-pointer">
                        Columns
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <button class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 rounded-lg shadow-sm transition-colors cursor-pointer">Reset</button>
                </div>
            </div>

            <!-- Right: Search input -->
            <div class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 font-medium">
                <span>Search:</span>
                <input type="text" id="tableSearch" placeholder="Search categories..." class="px-3 py-1.5 border border-slate-200 dark:border-slate-800 rounded-lg bg-white dark:bg-[#1e2235] text-slate-800 dark:text-slate-200 outline-none w-56 focus:border-indigo-500 transition-colors">
            </div>
        </div>

        <!-- Table Content -->
        <div class="flex-1 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-150 dark:border-slate-800 text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider select-none">
                        <th class="py-3 px-6 w-12 text-center">
                            <input type="checkbox" id="selectAllCheckbox" class="rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </th>
                        <th class="py-3 px-4 w-12">#</th>
                        <th class="py-3 px-4">Image</th>
                        <th class="py-3 px-4">Name</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Featured</th>
                        <th class="py-3 px-4">Created By</th>
                        <th class="py-3 px-4 w-16 text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="categoryTableBody" class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold text-slate-700 dark:text-slate-300">
                    <!-- Row 1 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">1</td>
                        <td class="py-3.5 px-4">
                            <!-- Image container with lightning logo placeholder -->
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-500 text-white font-bold shrink-0 shadow-sm overflow-hidden">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Electronics</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Featured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">2</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-600 text-white font-bold shrink-0 shadow-sm text-xs">MP</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Mobile Phones</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">3</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-500 text-white font-bold shrink-0 shadow-sm text-xs">L</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Laptops</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 4 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">4</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-500 text-white font-bold shrink-0 shadow-sm text-xs">T</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Televisions</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 5 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">5</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-500 text-white font-bold shrink-0 shadow-sm text-xs">C</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Cameras</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 6 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">6</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-500 text-white font-bold shrink-0 shadow-sm text-xs">F</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Fashion</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 7 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">7</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-500 text-white font-bold shrink-0 shadow-sm text-xs">M</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Men</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 8 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">8</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-500 text-white font-bold shrink-0 shadow-sm text-xs">W</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Women</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    <!-- Row 9 -->
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                        <td class="py-3.5 px-6 text-center">
                            <input type="checkbox" class="row-checkbox rounded text-indigo-600 focus:ring-indigo-500 border-slate-300 dark:border-slate-700">
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-400 dark:text-slate-650">9</td>
                        <td class="py-3.5 px-4">
                            <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-550 text-white font-bold shrink-0 shadow-sm text-xs">K</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-900 dark:text-white font-bold">Kids</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-emerald-100 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-400">Active</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1.5 rounded-md text-[11px] font-bold bg-rose-100 dark:bg-rose-950/40 text-rose-800 dark:text-rose-400">Unfeatured</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500 dark:text-slate-400">Super Admin</td>
                        <td class="py-3.5 px-4 text-center relative">
                            <button class="action-menu-btn p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors inline-block cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5zM12 18.75a.75.75 0 110-1.5.75.75 0 010 1.5z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Table footer with pagination info -->
        <div class="p-6 border-t border-slate-100 dark:border-slate-800/80 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between text-sm text-slate-500 dark:text-slate-400 font-medium shrink-0">
            <div>
                Showing 1 to 9 of 9 entries
            </div>
            <!-- Pagination Controls -->
            <div class="inline-flex items-center -space-x-px">
                <button class="px-3 py-1.5 rounded-l-lg border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-400 cursor-not-allowed" disabled>Previous</button>
                <button class="px-3.5 py-1.5 border-y border-r sm:border-r border-slate-200 dark:border-slate-800 bg-indigo-600 text-white font-bold">1</button>
                <button class="px-3 py-1.5 rounded-r-lg border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-400 cursor-not-allowed" disabled>Next</button>
            </div>
        </div>
    </div>

    <!-- Floating Action Menu Dropdown Container -->
    <div id="rowActionMenu" class="fixed w-36 bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-lg py-1.5 hidden z-50 animate-fade-in text-sm font-semibold">
        <a href="#" class="flex items-center gap-2 px-3 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            View
        </a>
        <a href="#" class="flex items-center gap-2 px-3 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
            </svg>
            Edit
        </a>
        <div class="border-t border-slate-100 dark:border-slate-800 my-1 border-solid"></div>
        <a href="#" class="flex items-center gap-2 px-3 py-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-950/20 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Delete
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Table Search Filtering
        const searchInput = document.getElementById('tableSearch');
        const rows = document.querySelectorAll('#categoryTableBody tr');

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase().trim();
                rows.forEach(row => {
                    const name = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
                    if (name.includes(term)) {
                        row.classList.remove('hidden');
                    } else {
                        row.classList.add('hidden');
                    }
                });
            });
        }

        // Table Checkboxes: Select All behavior
        const selectAll = document.getElementById('selectAllCheckbox');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');

        if (selectAll) {
            selectAll.addEventListener('change', (e) => {
                rowCheckboxes.forEach(cb => {
                    cb.checked = e.target.checked;
                    const row = cb.closest('tr');
                    if (e.target.checked) {
                        row.classList.add('bg-indigo-50/10', 'dark:bg-indigo-950/5');
                    } else {
                        row.classList.remove('bg-indigo-50/10', 'dark:bg-indigo-950/5');
                    }
                });
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', (e) => {
                const row = cb.closest('tr');
                if (cb.checked) {
                    row.classList.add('bg-indigo-50/10', 'dark:bg-indigo-950/5');
                } else {
                    row.classList.remove('bg-indigo-50/10', 'dark:bg-indigo-950/5');
                }
                
                // Update selectAll status
                const allChecked = Array.from(rowCheckboxes).every(c => c.checked);
                if (selectAll) selectAll.checked = allChecked;
            });
        });

        // Action Menu dropdown management
        const actionMenu = document.getElementById('rowActionMenu');
        const actionBtns = document.querySelectorAll('.action-menu-btn');

        actionBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const rect = btn.getBoundingClientRect();
                
                // Position floating action menu directly relative to the click trigger
                actionMenu.style.top = `${rect.bottom + window.scrollY + 5}px`;
                actionMenu.style.left = `${rect.right - 144 + window.scrollX}px`; // width of menu is 144px (w-36)
                
                actionMenu.classList.toggle('hidden');
            });
        });

        // Close menu on outside click
        document.addEventListener('click', (e) => {
            if (actionMenu && !actionMenu.classList.contains('hidden')) {
                actionMenu.classList.add('hidden');
            }
        });
    });
</script>
@endsection
