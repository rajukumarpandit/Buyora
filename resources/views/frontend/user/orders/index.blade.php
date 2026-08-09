@extends('layouts.frontend')

@section('title', 'My Orders - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-end justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 tracking-tight">My Orders</h1>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full lg:w-1/4">
                <x-user-sidebar />
            </div>

            <!-- Main Content -->
            <div class="w-full lg:w-3/4 space-y-8">
                
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900">Order History</h2>
                    <span class="text-gray-500 font-medium">{{ $orders->total() }} Orders</span>
                </div>

                @if($orders->count() > 0)
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                        <div class="bg-gray-50/50 border-b border-gray-100 p-4 sm:p-6 flex flex-wrap items-center justify-between gap-4">
                            <div class="grid grid-cols-2 sm:flex gap-6 sm:gap-12 w-full sm:w-auto">
                                <div>
                                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Order Placed</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total</p>
                                    <p class="text-sm font-semibold text-gray-900">₹{{ number_format($order->total) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Status</p>
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'partially_shipped' => 'bg-blue-50 text-blue-600 border-blue-100',
                                            'completed' => 'bg-green-50 text-green-600 border-green-100',
                                            'cancelled' => 'bg-red-50 text-red-600 border-red-100',
                                        ];
                                        $color = $statusColors[$order->status] ?? 'bg-gray-50 text-gray-600 border-gray-100';
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $color }}">
                                        {{ str_replace('_', ' ', ucfirst($order->status)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="w-full sm:w-auto flex items-center justify-between sm:justify-end gap-4">
                                <span class="text-sm font-bold text-gray-500">Order #{{ $order->order_number }}</span>
                                <a href="{{ route('user.orders.show', $order->id) }}" class="inline-flex items-center px-4 py-2 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="bg-white p-12 rounded-2xl shadow-sm border border-gray-100 text-center">
                <div class="w-24 h-24 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-6 text-brand-500">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h2 class="text-2xl font-serif font-bold text-gray-900 mb-2">No orders yet</h2>
                <p class="text-gray-500 mb-8">When you place an order, it will appear here.</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-brand-500 hover:bg-brand-600 text-white font-bold py-3 px-8 rounded-full shadow-lg transition-colors">
                    Start Shopping
                </a>
            </div>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
