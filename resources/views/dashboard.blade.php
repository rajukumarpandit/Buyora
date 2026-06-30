@extends('layouts.admin')

@section('title', 'Dashboard - Emoce Admin')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Page Actions -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Dashboard</h1>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400">
                <span class="hover:text-indigo-600 dark:hover:text-indigo-400">Home</span>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Dashboard</span>
            </nav>
        </div>
        <div class="flex items-center gap-3">
            <button class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </button>
            <button class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add New
            </button>
        </div>
    </div>

    <!-- Summary Metrics Cards Grid -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 shrink-0">
        <!-- Metric Card 1: Total Users -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 p-6 rounded-xl shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Users</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-slate-900 dark:text-white">12,459</span>
                    <span class="inline-flex items-center text-xs font-semibold text-emerald-600 dark:text-emerald-500">
                        &uarr; 12.5%
                    </span>
                </div>
            </div>
            <span class="flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </span>
        </div>

        <!-- Metric Card 2: Total Sales -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 p-6 rounded-xl shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Sales</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-slate-900 dark:text-white">$45,678</span>
                    <span class="inline-flex items-center text-xs font-semibold text-emerald-600 dark:text-emerald-500">
                        &uarr; 8.2%
                    </span>
                </div>
            </div>
            <span class="flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </span>
        </div>

        <!-- Metric Card 3: Total Orders -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 p-6 rounded-xl shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Orders</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-slate-900 dark:text-white">1,234</span>
                    <span class="inline-flex items-center text-xs font-semibold text-red-600 dark:text-red-500">
                        &darr; 3.1%
                    </span>
                </div>
            </div>
            <span class="flex items-center justify-center w-12 h-12 rounded-xl bg-amber-500/10 text-amber-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </span>
        </div>

        <!-- Metric Card 4: Page Views -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 p-6 rounded-xl shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
            <div class="space-y-2">
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Page Views</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-bold text-slate-900 dark:text-white">89,432</span>
                    <span class="inline-flex items-center text-xs font-semibold text-emerald-600 dark:text-emerald-500">
                        &uarr; 15.8%
                    </span>
                </div>
            </div>
            <span class="flex items-center justify-center w-12 h-12 rounded-xl bg-sky-500/10 text-sky-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </span>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 shrink-0">
        <!-- Revenue Overview Line Chart -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm p-6 lg:col-span-2">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Revenue Overview</h2>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <!-- Chart Time Filters -->
                    <div class="flex items-center bg-slate-100 dark:bg-slate-850 p-1 rounded-lg text-xs font-semibold select-none">
                        <button class="px-3 py-1.5 rounded-md text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-250 cursor-pointer">Week</button>
                        <button class="px-3 py-1.5 rounded-md bg-white dark:bg-[#1e2235] text-indigo-600 dark:text-white shadow-sm font-bold cursor-pointer">Month</button>
                        <button class="px-3 py-1.5 rounded-md text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-250 cursor-pointer">Year</button>
                    </div>
                    <!-- Custom Legends -->
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                            Revenue
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-400">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            Expenses
                        </span>
                    </div>
                </div>
            </div>
            <!-- Chart Wrapper -->
            <div class="h-80 relative">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Sales By Category Doughnut Chart -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm p-6">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Sales by Category</h2>
            </div>
            <!-- Chart Wrapper -->
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
            </div>
            <!-- Legend Tags Grid -->
            <div class="grid grid-cols-3 gap-2 mt-4 text-[11px] font-semibold text-slate-600 dark:text-slate-400 text-center">
                <div class="flex items-center justify-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                    <span>Electronics</span>
                </div>
                <div class="flex items-center justify-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Clothing</span>
                </div>
                <div class="flex items-center justify-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Food</span>
                </div>
                <div class="flex items-center justify-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                    <span>Books</span>
                </div>
                <div class="flex items-center justify-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    <span>Other</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Lists & Table Section -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 shrink-0">
        <!-- Recent Activities -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm p-6 flex flex-col h-[350px]">
            <div class="flex items-center justify-between mb-5 shrink-0">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Recent Activities</h2>
                <a href="#" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">View All</a>
            </div>
            <!-- Activity Lists -->
            <div class="flex-1 overflow-y-auto space-y-4 pr-1 scrollbar-thin scrollbar-thumb-slate-200 dark:scrollbar-thumb-slate-800">
                <!-- Activity Item 1 -->
                <div class="flex items-start gap-4">
                    <span class="flex items-center justify-center w-9 h-9 rounded-full bg-indigo-500/10 text-indigo-500 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11.571V9a4 4 0 00-8 0v2.571c0 2.91.796 5.647 2.183 7.971l.055.09M21 21v-1a4 4 0 00-3-3.87M21 11a4 4 0 00-3-3.87M18 17a4.993 4.993 0 00-3.08-1.5M18 7a4.993 4.993 0 00-3.08-1.5M12 6a3 3 0 120-6 3 3 0 020 6z"/>
                        </svg>
                    </span>
                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">Super Admin User logged in</p>
                        <p class="text-xs text-slate-400 dark:text-slate-500">14 seconds ago</p>
                    </div>
                </div>
                <!-- Activity Item 2 -->
                <div class="flex items-start gap-4">
                    <span class="flex items-center justify-center w-9 h-9 rounded-full bg-indigo-500/10 text-indigo-500 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11.571V9a4 4 0 00-8 0v2.571c0 2.91.796 5.647 2.183 7.971l.055.09M21 21v-1a4 4 0 00-3-3.87M21 11a4 4 0 00-3-3.87M18 17a4.993 4.993 0 00-3.08-1.5M18 7a4.993 4.993 0 00-3.08-1.5M12 6a3 3 0 120-6 3 3 0 020 6z"/>
                        </svg>
                    </span>
                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">Super Admin User logged in</p>
                        <p class="text-xs text-slate-400 dark:text-slate-500">3 minutes ago</p>
                    </div>
                </div>
                <!-- Activity Item 3 -->
                <div class="flex items-start gap-4">
                    <span class="flex items-center justify-center w-9 h-9 rounded-full bg-indigo-500/10 text-indigo-500 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11.571V9a4 4 0 00-8 0v2.571c0 2.91.796 5.647 2.183 7.971l.055.09M21 21v-1a4 4 0 00-3-3.87M21 11a4 4 0 00-3-3.87M18 17a4.993 4.993 0 00-3.08-1.5M18 7a4.993 4.993 0 00-3.08-1.5M12 6a3 3 0 120-6 3 3 0 020 6z"/>
                        </svg>
                    </span>
                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">Super Admin User logged in</p>
                        <p class="text-xs text-slate-400 dark:text-slate-500">4 months ago</p>
                    </div>
                </div>
                <!-- Activity Item 4 -->
                <div class="flex items-start gap-4">
                    <span class="flex items-center justify-center w-9 h-9 rounded-full bg-indigo-500/10 text-indigo-500 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11.571V9a4 4 0 00-8 0v2.571c0 2.91.796 5.647 2.183 7.971l.055.09M21 21v-1a4 4 0 00-3-3.87M21 11a4 4 0 00-3-3.87M18 17a4.993 4.993 0 00-3.08-1.5M18 7a4.993 4.993 0 00-3.08-1.5M12 6a3 3 0 120-6 3 3 0 020 6z"/>
                        </svg>
                    </span>
                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">Super Admin User logged in</p>
                        <p class="text-xs text-slate-400 dark:text-slate-500">4 months ago</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products Table -->
        <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm p-6 flex flex-col h-[350px]">
            <div class="flex items-center justify-between mb-5 shrink-0">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Top Products</h2>
                <a href="#" class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline">View All</a>
            </div>
            <div class="flex-1 overflow-y-auto pr-1 scrollbar-thin scrollbar-thumb-slate-200 dark:scrollbar-thumb-slate-800">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-800 text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider sticky top-0 bg-white dark:bg-[#161925] z-10 pb-3">
                            <th class="pb-3 font-semibold">Product</th>
                            <th class="pb-3 font-semibold text-right">Sales</th>
                            <th class="pb-3 font-semibold text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold text-slate-700 dark:text-slate-300">
                        <!-- Product 1 -->
                        <tr>
                            <td class="py-3.5 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 font-bold text-xs uppercase shrink-0">WH</span>
                                <span class="truncate">Wireless Headphones</span>
                            </td>
                            <td class="py-3.5 text-right font-medium">2,345</td>
                            <td class="py-3.5 text-right text-emerald-600 dark:text-emerald-500">$23,450</td>
                        </tr>
                        <!-- Product 2 -->
                        <tr>
                            <td class="py-3.5 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 font-bold text-xs uppercase shrink-0">SW</span>
                                <span class="truncate">Smart Watch</span>
                            </td>
                            <td class="py-3.5 text-right font-medium">1,876</td>
                            <td class="py-3.5 text-right text-emerald-600 dark:text-emerald-500">$18,760</td>
                        </tr>
                        <!-- Product 3 -->
                        <tr>
                            <td class="py-3.5 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 font-bold text-xs uppercase shrink-0">LS</span>
                                <span class="truncate">Laptop Stand</span>
                            </td>
                            <td class="py-3.5 text-right font-medium">1,543</td>
                            <td class="py-3.5 text-right text-emerald-600 dark:text-emerald-500">$15,430</td>
                        </tr>
                        <!-- Product 4 -->
                        <tr>
                            <td class="py-3.5 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 font-bold text-xs uppercase shrink-0">UC</span>
                                <span class="truncate">USB-C Cable</span>
                            </td>
                            <td class="py-3.5 text-right font-medium">1,234</td>
                            <td class="py-3.5 text-right text-emerald-600 dark:text-emerald-500">$12,340</td>
                        </tr>
                        <!-- Product 5 -->
                        <tr>
                            <td class="py-3.5 flex items-center gap-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 font-bold text-xs uppercase shrink-0">KB</span>
                                <span class="truncate">Keyboard</span>
                            </td>
                            <td class="py-3.5 text-right font-medium">987</td>
                            <td class="py-3.5 text-right text-emerald-600 dark:text-emerald-500">$9,870</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Load Chart.js CDN for interactive graphs -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Theme color helper function
        const isDark = () => document.documentElement.classList.contains('dark');
        
        // Color configuration based on theme
        const getChartColors = () => {
            const dark = isDark();
            return {
                text: dark ? '#94a3b8' : '#64748b',
                grid: dark ? 'rgba(51, 65, 85, 0.3)' : 'rgba(226, 232, 240, 0.7)',
                bgRevenue: 'rgba(99, 102, 241, 0.1)',
                bgExpenses: 'rgba(244, 63, 94, 0.05)',
            };
        };

        let colors = getChartColors();

        // 1. Revenue Overview Line Chart
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Revenue',
                        data: [10000, 18000, 15000, 28000, 25000, 35000, 30000, 42000, 38000, 48000, 45000, 52000],
                        borderColor: '#6366f1',
                        borderWidth: 3,
                        backgroundColor: colors.bgRevenue,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Expenses',
                        data: [6000, 11000, 9000, 18000, 16000, 22000, 19000, 26000, 24000, 31000, 29000, 33000],
                        borderColor: '#f43f5e',
                        borderWidth: 3,
                        backgroundColor: colors.bgExpenses,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 12,
                        backgroundColor: isDark() ? '#1e2235' : '#ffffff',
                        titleColor: isDark() ? '#ffffff' : '#0f172a',
                        bodyColor: isDark() ? '#cbd5e1' : '#334155',
                        borderColor: isDark() ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.dataset.label + ': $' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: colors.text,
                            font: {
                                family: 'Outfit',
                                size: 11
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: colors.grid,
                            drawTicks: false
                        },
                        border: {
                            dash: [5, 5]
                        },
                        ticks: {
                            color: colors.text,
                            callback: function(value) {
                                return '$' + (value / 1000) + 'K';
                            },
                            font: {
                                family: 'Outfit',
                                size: 11
                            }
                        }
                    }
                }
            }
        });

        // 2. Sales by Category Doughnut Chart
        const ctxCategory = document.getElementById('categoryChart').getContext('2d');
        const categoryChart = new Chart(ctxCategory, {
            type: 'doughnut',
            data: {
                labels: ['Electronics', 'Clothing', 'Food', 'Books', 'Other'],
                datasets: [{
                    data: [40, 25, 15, 12, 8],
                    backgroundColor: [
                        '#6366f1', // Indigo
                        '#10b981', // Emerald
                        '#f59e0b', // Amber
                        '#0ea5e9', // Sky
                        '#94a3b8'  // Slate
                    ],
                    borderWidth: isDark() ? 3 : 2,
                    borderColor: isDark() ? '#161925' : '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        padding: 10,
                        backgroundColor: isDark() ? '#1e2235' : '#ffffff',
                        titleColor: isDark() ? '#ffffff' : '#0f172a',
                        bodyColor: isDark() ? '#cbd5e1' : '#334155',
                        borderColor: isDark() ? '#334155' : '#e2e8f0',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.raw + '%';
                            }
                        }
                    }
                }
            }
        });

        // Listen for theme change events to dynamically update chart colors
        const observer = new MutationObserver(() => {
            const newColors = getChartColors();
            
            // Update line chart colors
            revenueChart.options.scales.x.ticks.color = newColors.text;
            revenueChart.options.scales.y.ticks.color = newColors.text;
            revenueChart.options.scales.y.grid.color = newColors.grid;
            revenueChart.data.datasets[0].backgroundColor = newColors.bgRevenue;
            revenueChart.data.datasets[1].backgroundColor = newColors.bgExpenses;
            
            // Update tooltip styling settings
            const dark = isDark();
            const tooltipConfig = {
                backgroundColor: dark ? '#1e2235' : '#ffffff',
                titleColor: dark ? '#ffffff' : '#0f172a',
                bodyColor: dark ? '#cbd5e1' : '#334155',
                borderColor: dark ? '#334155' : '#e2e8f0',
            };
            Object.assign(revenueChart.options.plugins.tooltip, tooltipConfig);
            Object.assign(categoryChart.options.plugins.tooltip, tooltipConfig);

            // Update category border color
            categoryChart.data.datasets[0].borderColor = dark ? '#161925' : '#ffffff';
            categoryChart.data.datasets[0].borderWidth = dark ? 3 : 2;

            revenueChart.update();
            categoryChart.update();
        });

        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class']
        });
    });
</script>
@endsection
