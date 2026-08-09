@extends('layouts.frontend')

@section('title', 'Order Details - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full lg:w-1/4 hidden lg:block">
                <x-user-sidebar />
            </div>

            <!-- Main Content -->
            <div class="w-full lg:w-3/4">
                <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('user.orders.index') }}" class="inline-flex items-center text-sm font-bold text-brand-600 hover:text-brand-700 mb-4 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Orders
                </a>
                <h1 class="text-3xl font-serif font-bold text-gray-900 tracking-tight">Order #{{ $order->order_number }}</h1>
                <p class="text-gray-500 mt-1 font-medium">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
            </div>
            <div>
                @php
                    $statusColors = [
                        'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                        'processing' => 'bg-blue-50 text-blue-600 border-blue-100',
                        'partially_shipped' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                        'shipped' => 'bg-purple-50 text-purple-600 border-purple-100',
                        'delivered' => 'bg-green-50 text-green-600 border-green-100',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-100',
                    ];
                    $color = $statusColors[$order->status] ?? 'bg-gray-50 text-gray-600 border-gray-100';
                @endphp
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold border {{ $color }}">
                    {{ str_replace('_', ' ', ucfirst($order->status)) }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-8 bg-green-50 text-green-600 p-4 rounded-xl border border-green-100 font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-8 bg-red-50 text-red-600 p-4 rounded-xl border border-red-100 font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($order->items->where('status', 'pending')->count() === $order->items->count())
            <div class="mb-8 flex justify-end">
                <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this entire order?');">
                    @csrf
                    <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 px-6 py-2.5 rounded-xl text-sm font-bold transition-colors border border-red-100">
                        Cancel Order
                    </button>
                </form>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Order Items -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Items Ordered</h2>
                    </div>
                    
                    <div class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <div class="p-6 flex flex-col sm:flex-row gap-6">
                                <!-- Image -->
                                <div class="w-20 h-28 sm:w-24 sm:h-32 shrink-0 bg-gray-100 rounded-xl overflow-hidden border border-gray-200">
                                    <img src="{{ $item->product && $item->product->image ? asset('storage/' . $item->product->image) : 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200&h=200&fit=crop' }}" class="w-full h-full object-cover">
                                </div>
                                
                                <!-- Details -->
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-start gap-4 mb-2">
                                            <h3 class="text-base font-bold text-gray-900 line-clamp-2 leading-tight">
                                                @if($item->product)
                                                    <a href="{{ route('product.show', $item->product->id) }}" class="hover:text-brand-600 transition">{{ $item->product_name }}</a>
                                                @else
                                                    {{ $item->product_name }}
                                                @endif
                                            </h3>
                                            <span class="text-base font-bold text-gray-900 whitespace-nowrap">₹{{ number_format($item->total) }}</span>
                                        </div>
                                        
                                        @if($item->variant_name)
                                            <p class="text-sm text-gray-500 font-medium">Variant: {{ $item->variant_name }}</p>
                                        @endif
                                        <p class="text-sm text-gray-500 font-medium mt-1">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price) }}</p>
                                    </div>
                                    
                                    <!-- Shipment Status -->
                                    <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            @if($item->status === 'delivered')
                                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                                <span class="text-sm font-bold text-gray-900">Delivered</span>
                                            @elseif($item->status === 'shipped')
                                                <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                                                <span class="text-sm font-bold text-gray-900">Shipped</span>
                                            @elseif($item->status === 'processed')
                                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                                <span class="text-sm font-bold text-gray-900">Processed</span>
                                            @elseif($item->status === 'cancelled')
                                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                                <span class="text-sm font-bold text-gray-900">Cancelled</span>
                                            @else
                                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                <span class="text-sm font-bold text-gray-900">Pending</span>
                                            @endif
                                        </div>
                                        @if($item->tracking_number)
                                            <div class="text-xs font-medium text-gray-500 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                                                Tracking: <span class="font-bold text-gray-900">{{ $item->tracking_number }}</span>
                                            </div>
                                        @endif
                                        @if($item->status === 'pending')
                                            <form action="{{ route('user.orders.items.cancel', ['orderId' => $order->id, 'itemId' => $item->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this item?');">
                                                @csrf
                                                <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-700 underline">Cancel Item</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary & Info -->
            <div class="space-y-6">
                <!-- Summary -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h2>
                    
                    <div class="space-y-3 text-sm font-medium text-gray-500 mb-4 pb-4 border-b border-gray-100">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="text-gray-900">₹{{ number_format($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping</span>
                            <span class="{{ $order->shipping == 0 ? 'text-green-600 font-bold' : 'text-gray-900' }}">
                                {{ $order->shipping == 0 ? 'Free' : '₹' . number_format($order->shipping) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tax</span>
                            <span class="text-gray-900">₹{{ number_format($order->tax) }}</span>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-end mb-6">
                        <span class="text-base font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-gray-900">₹{{ number_format($order->total) }}</span>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Payment Method</p>
                        <p class="text-sm font-semibold text-gray-900">
                            {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Credit Card' }} 
                            <span class="text-gray-400 font-normal">({{ ucfirst($order->payment_status) }})</span>
                        </p>
                    </div>
                </div>

                <!-- Shipping Details -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Shipping Address</h2>
                    
                    <address class="not-italic text-sm text-gray-600 space-y-1">
                        <p class="font-bold text-gray-900 text-base mb-2">{{ $order->shipping_name }}</p>
                        <p>{{ $order->shipping_address }}</p>
                        <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                        <p>{{ $order->shipping_country }}</p>
                        
                        <div class="pt-4 mt-4 border-t border-gray-100 space-y-2">
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                {{ $order->shipping_phone }}
                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                {{ $order->shipping_email }}
                            </p>
                        </div>
                    </address>
                </div>
            </div>

        </div>
            </div>
        </div>
    </div>
</div>
@endsection
