@extends('layouts.frontend')

@section('title', 'Order Tracking - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex justify-between items-end">
            <div>
                <a href="{{ route('track-order.index') }}" class="inline-flex items-center text-sm font-bold text-brand-600 hover:text-brand-700 mb-4 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Track Another Order
                </a>
                <h1 class="text-3xl font-serif font-bold text-gray-900 tracking-tight">Tracking Order #{{ $order->order_number }}</h1>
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

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Shipment Details</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($order->items as $item)
                    <div class="p-6 sm:p-8 flex flex-col sm:flex-row gap-6">
                        <!-- Image -->
                        <div class="w-20 h-28 sm:w-24 sm:h-32 shrink-0 bg-gray-100 rounded-2xl overflow-hidden border border-gray-200">
                            <img src="{{ $item->product && $item->product->image ? asset('storage/' . $item->product->image) : 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200&h=200&fit=crop' }}" class="w-full h-full object-cover">
                        </div>
                        
                        <!-- Details -->
                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-bold text-gray-900 line-clamp-2 leading-tight mb-2">
                                    {{ $item->product_name }}
                                </h3>
                                @if($item->variant_name)
                                    <p class="text-sm text-gray-500 font-medium">Variant: {{ $item->variant_name }}</p>
                                @endif
                                <p class="text-sm text-gray-500 font-medium mt-1">Qty: {{ $item->quantity }}</p>
                            </div>
                            
                            <!-- Shipment Status Bar -->
                            <div class="mt-6 pt-4 border-t border-gray-50">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-bold {{ $item->status === 'cancelled' ? 'text-red-600' : 'text-gray-900' }}">
                                        @if($item->status === 'delivered')
                                            Delivered
                                        @elseif($item->status === 'shipped')
                                            Shipped
                                        @elseif($item->status === 'processed')
                                            Processed
                                        @elseif($item->status === 'cancelled')
                                            Cancelled
                                        @else
                                            Pending
                                        @endif
                                    </span>
                                    @if($item->tracking_number)
                                        <span class="text-sm font-medium text-gray-500">Tracking: <span class="font-bold text-gray-900">{{ $item->tracking_number }}</span></span>
                                    @endif
                                </div>
                                @if($item->status !== 'cancelled')
                                    <div class="w-full bg-gray-100 rounded-full h-2">
                                        <div class="bg-brand-500 h-2 rounded-full transition-all duration-500" style="width: {{ $item->status === 'delivered' ? '100%' : ($item->status === 'shipped' ? '75%' : ($item->status === 'processed' ? '50%' : '25%')) }}"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Delivery Address</h2>
            <address class="not-italic text-sm text-gray-600 space-y-1">
                <p class="font-bold text-gray-900 text-base mb-2">{{ $order->shipping_name }}</p>
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                <p>{{ $order->shipping_country }}</p>
            </address>
        </div>

    </div>
</div>
@endsection
