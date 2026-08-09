<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Emoce Admin')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    @stack('styles')
</head>
<body class="h-full bg-slate-50 dark:bg-[#0f111a] text-slate-800 dark:text-slate-200 transition-colors duration-200">
    <!-- Sidebar Overlay for mobile -->
    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-sm lg:hidden hidden animate-fade-in"></div>

    <div class="flex h-full overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex flex-col w-64 transition-all duration-300 transform -translate-x-full bg-white border-r border-slate-200 dark:bg-[#161925] dark:border-slate-800 lg:static lg:translate-x-0 shrink-0">
            <!-- Brand Logo Header -->
            <div class="brand-container flex items-center justify-between h-16 px-6 border-b border-slate-200 dark:border-slate-800 shrink-0">
                <a href="/" class="flex items-center gap-2">
                    <!-- Lightning Bolt SVG Icon -->
                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-500/10 text-indigo-500 shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </span>
                    <span id="brand-text" class="text-lg font-bold tracking-tight text-slate-950 dark:text-white transition-opacity duration-200 truncate">Emoce Admin</span>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-500 hover:text-slate-700 dark:hover:text-slate-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Sidebar Navigation Links -->
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-1.5 scrollbar-thin scrollbar-thumb-slate-200 dark:scrollbar-thumb-slate-800">
                <!-- Group 1: General -->
                <div class="space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="group flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800' }} transition-colors">
                        <svg class="mr-3 flex-shrink-0 h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-indigo-700 dark:text-indigo-400' : 'text-slate-400 group-hover:text-slate-500 dark:text-slate-500 dark:group-hover:text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>

                    <!-- Orders -->
                    <a href="{{ route('orders.index') }}" class="group flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('orders.*') ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400' : 'text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800' }} transition-colors">
                        <svg class="mr-3 flex-shrink-0 h-5 w-5 {{ request()->routeIs('orders.*') ? 'text-indigo-700 dark:text-indigo-400' : 'text-slate-400 group-hover:text-slate-500 dark:text-slate-500 dark:group-hover:text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Orders
                    </a>

                    <!-- Category Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-category" data-tooltip="Category" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('categories*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <span class="menu-text">Category</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-category" class="submenu-list pl-10 pr-2 py-1 space-y-1 {{ request()->is('categories*') ? '' : 'hidden' }}">
                            <a href="/categories" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('categories') || request()->is('categories/trash') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Category List</a>
                            <a href="{{ route('categories.create') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('categories/create') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Add Category</a>
                        </div>
                    </div>

                    <!-- Brand Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-brand" data-tooltip="Brand" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('brands*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="menu-text">Brand</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-brand" class="submenu-list pl-10 pr-2 py-1 space-y-1 {{ request()->is('brands*') ? '' : 'hidden' }}">
                            <a href="/brands" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('brands') || request()->is('brands/trash') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Brand List</a>
                            <a href="{{ route('brands.create') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('brands/create') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Add Brand</a>
                        </div>
                    </div>

                    <!-- Tax Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-tax" data-tooltip="Tax" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('taxes*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                                </svg>
                                <span class="menu-text">Tax</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-tax" class="submenu-list pl-10 pr-2 py-1 space-y-1 {{ request()->is('taxes*') ? '' : 'hidden' }}">
                            <a href="/taxes" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('taxes') || request()->is('taxes/trash') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Tax List</a>
                            <a href="{{ route('taxes.create') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('taxes/create') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Add Tax</a>
                        </div>
                    </div>

                    <!-- Commission Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-commission" data-tooltip="Commission" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('commissions*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="menu-text">Commission</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-commission" class="submenu-list pl-10 pr-2 py-1 space-y-1 {{ request()->is('commissions*') ? '' : 'hidden' }}">
                            <a href="/commissions" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('commissions') || request()->is('commissions/trash') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Commission List</a>
                            <a href="{{ route('commissions.create') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('commissions/create') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Add Commission</a>
                        </div>
                    </div>

                    <!-- Attribute Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-attribute" data-tooltip="Attribute" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('attributes*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                                <span class="menu-text">Attribute</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-attribute" class="submenu-list pl-10 pr-2 py-1 space-y-1 {{ request()->is('attributes*') ? '' : 'hidden' }}">
                            <a href="/attributes" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('attributes') || request()->is('attributes/trash') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Attribute List</a>
                            <a href="{{ route('attributes.create') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('attributes/create') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Add Attribute</a>
                        </div>
                    </div>

                    <!-- Product Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-product" data-tooltip="Product" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('products*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span class="menu-text">Product</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-505" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-product" class="submenu-list pl-10 pr-2 py-1 space-y-1 {{ request()->is('products*') ? '' : 'hidden' }}">
                            <a href="/products" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('products') || request()->is('products/trash') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Product List</a>
                            <a href="{{ route('products.create') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('products/create') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Add Product</a>
                        </div>
                    </div>

                    <!-- Components Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-components" data-tooltip="Components" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <span class="menu-text">Components</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-components" class="submenu-list pl-10 pr-2 py-1 space-y-1 hidden">
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Buttons</a>
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Cards</a>
                        </div>
                    </div>

                    <!-- Forms Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-forms" data-tooltip="Forms" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span class="menu-text">Forms</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-forms" class="submenu-list pl-10 pr-2 py-1 space-y-1 hidden">
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Layouts</a>
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Validation</a>
                        </div>
                    </div>

                    <!-- Tables Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-tables" data-tooltip="Tables" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <span class="menu-text">Tables</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-tables" class="submenu-list pl-10 pr-2 py-1 space-y-1 hidden">
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Basic Tables</a>
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Data Tables</a>
                        </div>
                    </div>

                    <!-- Pages Dropdown Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-pages" data-tooltip="Pages" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span class="menu-text">Pages</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-pages" class="submenu-list pl-10 pr-2 py-1 space-y-1 hidden">
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Profile</a>
                            <a href="#" class="block px-3 py-2 text-[14px] font-medium rounded-lg text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Login</a>
                        </div>
                    </div>

                    <!-- Charts Link -->
                    <a href="#" data-tooltip="Charts" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[15px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span class="menu-text">Charts</span>
                    </a>

                    <!-- Icons Link -->
                    <a href="#" data-tooltip="Icons" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[15px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.248.588 1.81l-3.97 2.883a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.883a1 1 0 00-1.178 0l-3.97 2.883c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118L2.98 10.1c-.772-.562-.373-1.81.588-1.81h4.907a1 1 0 00.95-.69l1.519-4.674z"/>
                        </svg>
                        <span class="menu-text">Icons</span>
                    </a>
                </div>

                <!-- Group 2: Settings Section -->
                <div class="pt-4 space-y-1">
                    <p class="menu-text px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Settings</p>
                    
                    <!-- Users Link -->
                    <a href="{{ route('users.index') }}" data-tooltip="Users" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('users*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span class="menu-text">Users</span>
                    </a>

                    <!-- Roles Link -->
                    <div>
                        <a href="#" data-toggle="submenu" data-target="submenu-roles" data-tooltip="Roles and Permission" class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('roles*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span class="menu-text">Roles and Permission</span>
                            </div>
                            <svg class="menu-chevron w-4 h-4 transition-transform text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <div id="submenu-roles" class="submenu-list pl-10 pr-2 py-1 space-y-1 {{ request()->is('roles*') ? '' : 'hidden' }}">
                            <a href="{{ route('roles.index') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('roles') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Role List</a>
                            <a href="{{ route('roles.create') }}" class="block px-3 py-2 text-[14px] font-medium rounded-lg {{ request()->is('roles/create') ? 'text-indigo-600 dark:text-indigo-400 font-bold' : 'text-slate-600 dark:text-slate-400' }} hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Permissions</a>
                        </div>
                    </div>

                    <!-- Activity Logs Link -->
                    <a href="{{ route('activity-logs.index') }}" data-tooltip="Activity Logs" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[15px] font-medium {{ request()->is('activity-logs*') ? 'bg-indigo-50/50 dark:bg-indigo-950/10 text-indigo-600 dark:text-indigo-400 font-bold border-l-2 border-indigo-600 pl-2.5' : 'text-slate-700 dark:text-slate-300' }} hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="menu-text">Activity Logs</span>
                    </a>

                    <!-- Settings Link -->
                    <a href="#" data-tooltip="Settings" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[15px] font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 group transition-all">
                        <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="menu-text">Settings</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Body Wrapper -->
        <div id="main-content" class="flex flex-col flex-1 min-w-0 overflow-hidden">
            <!-- Header -->
            <header class="flex items-center justify-between h-16 px-6 bg-white border-b border-slate-200 dark:bg-[#161925] dark:border-slate-800 shrink-0">
                <!-- Left: Toggle Menu Button -->
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="p-2 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

                <!-- Right: Mode Toggle, Notifications, User Profile -->
                <div class="flex items-center gap-4">
                    <!-- Theme Mode Toggle -->
                    <button onclick="toggleTheme()" class="p-2 text-slate-500 rounded-lg hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 transition-colors">
                        <!-- Sun Icon (visible in Dark mode to switch to Light) -->
                        <svg id="theme-toggle-light-icon" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464a1 1 0 10-1.414 1.414l.707.707a1 1 0 001.414-1.414l-.707-.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/>
                        </svg>
                        <!-- Moon Icon (visible in Light mode to switch to Dark) -->
                        <svg id="theme-toggle-dark-icon" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                        </svg>
                    </button>

                    <!-- Notifications Dropdown -->
                    <button class="relative p-2 text-slate-500 rounded-lg hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-4 h-4 text-[10px] font-bold text-white bg-red-500 rounded-full flex items-center justify-center border-2 border-white dark:border-[#161925]">3</span>
                    </button>

                    <!-- Divider -->
                    <div class="h-6 w-px bg-slate-200 dark:bg-slate-800"></div>

                    <!-- User Profile Dropdown -->
                    <div class="relative">
                        <button id="user-menu-button" class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            <span class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-500 text-white font-bold text-sm tracking-tight">
                                {{ strtoupper(substr(auth()->user()->name ?? 'JD', 0, 2)) }}
                            </span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- User Profile Card Dropdown Menu -->
                        <div id="user-menu-dropdown" class="absolute right-0 mt-2.5 w-64 bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-lg ring-1 ring-black/5 py-2 hidden z-50 animate-fade-in">
                            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-800 flex items-center gap-3">
                                <span class="flex items-center justify-center w-10 h-10 rounded-full bg-indigo-500 text-white font-bold text-base tracking-tight">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'JD', 0, 2)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ auth()->user()->name ?? 'Super Admin' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@zyrocart.com' }}</p>
                                </div>
                            </div>
                            <div class="py-1">
                                <a href="#" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    My Profile
                                </a>
                                <a href="#" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    Settings
                                </a>
                            </div>
                            <div class="border-t border-slate-200 dark:border-slate-800 py-1">
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-950/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto px-6 py-8">
                <div class="max-w-7xl mx-auto space-y-6">
                    @if (session('success'))
                        <div class="p-4 mb-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 dark:bg-emerald-950/20 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900/50 shadow-sm flex items-center gap-2 animate-fade-in" role="alert">
                            <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-bold">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 dark:bg-red-950/20 dark:text-red-400 border border-red-200 dark:border-red-900/50 shadow-sm flex items-center gap-2 animate-fade-in" role="alert">
                            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span class="font-bold">{{ session('error') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="h-14 px-6 bg-white border-t border-slate-200 dark:bg-[#161925] dark:border-slate-800 shrink-0 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>&copy; {{ date('Y') }} <a href="/" class="hover:text-indigo-600 dark:hover:text-indigo-400 font-medium">Emoce Admin</a>. All rights reserved.</span>
                <span class="flex items-center gap-4">
                    <a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-400">Privacy Policy</a>
                    <a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-400">Terms of Service</a>
                </span>
            </footer>
        </div>
    </div>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Initialize Toastr with options and handle Laravel Flash Messages -->
    <script>
        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            @if(session('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if(session('error'))
                toastr.error("{{ session('error') }}");
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
