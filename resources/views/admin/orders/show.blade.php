@extends('layouts.admin')

@section('title', 'Order Details - Emoce Admin')

@section('content')
<div class="space-y-6 animate-fade-in">
    <!-- Breadcrumb & Page Actions -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between shrink-0">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Order #{{ $order->order_number }}</h1>
                @php
                    $statusConfig = [
                        'pending' => ['bg' => 'bg-amber-100 dark:bg-amber-500/10', 'text' => 'text-amber-700 dark:text-amber-400', 'dot' => 'bg-amber-500'],
                        'processing' => ['bg' => 'bg-blue-100 dark:bg-blue-500/10', 'text' => 'text-blue-700 dark:text-blue-400', 'dot' => 'bg-blue-500'],
                        'partially_shipped' => ['bg' => 'bg-indigo-100 dark:bg-indigo-500/10', 'text' => 'text-indigo-700 dark:text-indigo-400', 'dot' => 'bg-indigo-500'],
                        'shipped' => ['bg' => 'bg-purple-100 dark:bg-purple-500/10', 'text' => 'text-purple-700 dark:text-purple-400', 'dot' => 'bg-purple-500'],
                        'delivered' => ['bg' => 'bg-emerald-100 dark:bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-400', 'dot' => 'bg-emerald-500'],
                        'cancelled' => ['bg' => 'bg-red-100 dark:bg-red-500/10', 'text' => 'text-red-700 dark:text-red-400', 'dot' => 'bg-red-500'],
                    ];
                    $conf = $statusConfig[$order->status] ?? ['bg' => 'bg-slate-100 dark:bg-slate-800', 'text' => 'text-slate-700 dark:text-slate-300', 'dot' => 'bg-slate-500'];
                @endphp
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider {{ $conf['bg'] }} {{ $conf['text'] }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $conf['dot'] }} animate-pulse"></span>
                    {{ str_replace('_', ' ', $order->status) }}
                </span>
            </div>
            <nav class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">
                <span class="hover:text-indigo-600 dark:hover:text-indigo-400">Dashboard</span>
                <span class="mx-2">/</span>
                <a href="{{ route('orders.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">Order List</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 dark:text-slate-300">Details</span>
            </nav>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-800 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back
            </a>
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print Invoice
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 p-4 rounded-xl border border-emerald-200/50 dark:border-emerald-500/20 text-sm font-bold flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 p-4 rounded-xl border border-red-200/50 dark:border-red-500/20 text-sm font-bold flex flex-col gap-2 shadow-sm">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Please fix the following errors:
            </div>
            <ul class="list-disc list-inside ml-8 font-medium">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Order Items & Shipping -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Items Box -->
            <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 flex justify-between items-center shrink-0">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Order Items</h2>
                    <span class="text-sm font-medium text-slate-500">{{ $order->items->count() }} Items</span>
                </div>
                
                <form action="{{ route('orders.status', $order->id) }}" method="POST">
                    @csrf
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse whitespace-nowrap min-w-[600px]">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider select-none">
                                    <th class="py-3 px-4 w-12 text-center">Select</th>
                                    <th class="py-3 px-4">Item Details</th>
                                    <th class="py-3 px-4 text-right">Price</th>
                                    <th class="py-3 px-4 text-center">Qty</th>
                                    <th class="py-3 px-4 text-right">Total</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50 text-sm font-semibold text-slate-700 dark:text-slate-300">
                                @foreach($order->items as $item)
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-all">
                                        <td class="py-3 px-4 text-center">
                                            @if($item->status === 'cancelled' || $item->status === 'delivered')
                                                <input type="checkbox" disabled class="w-4 h-4 text-slate-400 rounded border-slate-300 opacity-50 cursor-not-allowed">
                                            @else
                                                <input type="checkbox" name="items[]" value="{{ $item->id }}" class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 cursor-pointer">
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded border border-slate-200 dark:border-slate-700 overflow-hidden shrink-0">
                                                    @if($item->product && $item->product->image)
                                                        <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center bg-slate-50 dark:bg-slate-800 text-slate-400">
                                                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900 dark:text-white">{{ $item->product_name }}</div>
                                                    @if($item->variant_name)
                                                        <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400 mt-0.5">{{ $item->variant_name }}</div>
                                                    @endif
                                                    @if($item->tracking_number)
                                                        <div class="text-[11px] font-bold text-indigo-600 dark:text-indigo-400 mt-1 flex items-center gap-1">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                                            {{ $item->tracking_number }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-right font-medium">₹{{ number_format($item->price) }}</td>
                                        <td class="py-3 px-4 text-center text-slate-900 dark:text-white font-bold">{{ $item->quantity }}</td>
                                        <td class="py-3 px-4 text-right font-bold text-slate-900 dark:text-white">₹{{ number_format($item->total) }}</td>
                                        <td class="py-3 px-4 text-center">
                                            @php
                                                $itemConf = $statusConfig[$item->status] ?? ['bg' => 'bg-slate-100 dark:bg-slate-800', 'text' => 'text-slate-700 dark:text-slate-300', 'dot' => 'bg-slate-500'];
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $itemConf['bg'] }} {{ $itemConf['text'] }}">
                                                {{ str_replace('_', ' ', $item->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($order->items->whereNotIn('status', ['delivered', 'cancelled'])->count() > 0)
                        <div class="p-5 bg-slate-50/50 dark:bg-slate-900/30 border-t border-slate-200 dark:border-slate-800 flex flex-col md:flex-row gap-4 items-end justify-between">
                            <div class="w-full md:w-1/3">
                                <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Update Selected To</label>
                                <select name="status" class="w-full appearance-none bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium px-4 py-2 outline-none focus:border-indigo-500 transition-colors text-slate-700 dark:text-slate-300 h-[38px]" required>
                                    <option value="">Choose Status...</option>
                                    <option value="processed">Processed</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div class="w-full md:w-1/3">
                                <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Tracking (If Shipped)</label>
                                <input type="text" name="tracking_number" placeholder="Enter tracking #..." class="w-full bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-medium px-4 py-2 outline-none focus:border-indigo-500 transition-colors text-slate-700 dark:text-slate-300 h-[38px]">
                            </div>
                            <button type="submit" class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm h-[38px] flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Update Items
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Right: Summary & Customer Info -->
        <div class="space-y-6">
            
            <!-- Summary Box -->
            <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 shrink-0">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Order Summary</h2>
                </div>
                
                <div class="p-6">
                    <div class="space-y-3 text-sm font-semibold text-slate-600 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800 pb-5 mb-5">
                        <div class="flex justify-between items-center">
                            <span>Subtotal</span>
                            <span class="text-slate-900 dark:text-white">₹{{ number_format($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Shipping</span>
                            <span class="text-slate-900 dark:text-white">₹{{ number_format($order->shipping) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Tax</span>
                            <span class="text-slate-900 dark:text-white">₹{{ number_format($order->tax) }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center mb-6">
                        <span class="font-bold text-slate-900 dark:text-white text-base">Total</span>
                        <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">₹{{ number_format($order->total) }}</span>
                    </div>

                    <div class="bg-slate-50 dark:bg-slate-900/50 rounded-lg p-4 border border-slate-200 dark:border-slate-700/50">
                        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Payment Method</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white flex justify-between items-center">
                            {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Credit Card' }} 
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Customer Box -->
            <div class="bg-white dark:bg-[#161925] border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="px-6 py-5 border-b border-slate-200 dark:border-slate-800 shrink-0">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Shipping Detail</h2>
                </div>
                
                <div class="p-6">
                    <address class="not-italic text-sm font-semibold text-slate-600 dark:text-slate-400 space-y-2">
                        <p class="font-bold text-slate-900 dark:text-white text-base mb-3">{{ $order->shipping_name }}</p>
                        
                        <p class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>{{ $order->shipping_address }}<br>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}<br>{{ $order->shipping_country }}</span>
                        </p>
                        
                        <div class="pt-4 mt-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="text-slate-900 dark:text-white">{{ $order->shipping_phone }}</span>
                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span class="text-slate-900 dark:text-white break-all">{{ $order->shipping_email }}</span>
                            </p>
                        </div>
                    </address>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
