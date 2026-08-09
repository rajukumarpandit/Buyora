@extends('layouts.frontend')

@section('title', 'Your Bag - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-end justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 tracking-tight">Shopping Bag</h1>
            <span class="text-gray-500 font-medium">{{ $totals['count'] }} Items</span>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-xl border border-green-100 mb-6 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(count($cart) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left: Cart Items -->
                <div class="lg:col-span-8 space-y-4">
                    @foreach($cart as $id => $item)
                        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row gap-6">
                            <!-- Image -->
                            <div class="w-24 h-32 sm:w-32 sm:h-40 shrink-0 bg-gray-100 rounded-xl overflow-hidden border border-gray-200">
                                <img src="{{ $item['image'] }}" class="w-full h-full object-cover">
                            </div>
                            
                            <!-- Details -->
                            <div class="flex-1 flex flex-col justify-between">
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900 line-clamp-2 leading-tight mb-1">
                                            <a href="{{ route('product.show', $item['product_id']) }}" class="hover:text-brand-600 transition">{{ $item['name'] }}</a>
                                        </h3>
                                        @if($item['variant_name'])
                                            <p class="text-sm text-gray-500 font-medium">Variant: {{ $item['variant_name'] }}</p>
                                        @endif
                                    </div>
                                    <span class="text-lg font-bold text-gray-900 whitespace-nowrap">₹{{ number_format($item['price']) }}</span>
                                </div>
                                
                                <div class="flex items-center justify-between mt-6">
                                    <!-- Quantity Update -->
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="cart_item_id" value="{{ $id }}">
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">-</button>
                                        <span class="w-10 text-center text-sm font-bold">{{ $item['quantity'] }}</span>
                                        <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">+</button>
                                    </form>

                                    <!-- Remove -->
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="cart_item_id" value="{{ $id }}">
                                        <button type="submit" class="text-sm font-bold text-gray-400 hover:text-red-500 transition-colors underline">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Right: Order Summary -->
                <div class="lg:col-span-4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                        <h2 class="text-xl font-bold font-serif text-gray-900 mb-6 border-b border-gray-100 pb-4">Order Summary</h2>
                        
                        <div class="space-y-4 text-sm font-medium text-gray-500 mb-6">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span class="text-gray-900">₹{{ number_format($totals['subtotal']) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Shipping</span>
                                <span class="{{ $totals['shipping'] === 0 ? 'text-green-600 font-bold' : 'text-gray-900' }}">
                                    {{ $totals['shipping'] === 0 ? 'Free' : '₹' . number_format($totals['shipping']) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span>Estimated Tax (5%)</span>
                                <span class="text-gray-900">₹{{ number_format($totals['tax']) }}</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mb-8 flex justify-between items-end">
                            <span class="text-base font-bold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-gray-900">₹{{ number_format($totals['total']) }}</span>
                        </div>

                        <!-- Proceed to Checkout -->
                        <a href="{{ route('checkout.index') }}" class="w-full block text-center bg-gray-900 hover:bg-brand-600 text-white font-bold py-4 rounded-xl shadow-lg transition-colors">
                            Proceed to Checkout
                        </a>
                        
                        <p class="text-xs text-center text-gray-400 mt-4 flex items-center justify-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Secure Checkout
                        </p>
                    </div>
                </div>

            </div>
        @else
            <div class="bg-white p-12 rounded-2xl shadow-sm border border-gray-100 text-center">
                <div class="w-24 h-24 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-6 text-brand-500">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h2 class="text-2xl font-serif font-bold text-gray-900 mb-2">Your bag is empty</h2>
                <p class="text-gray-500 mb-8">Looks like you haven't added anything to your bag yet.</p>
                <a href="{{ route('home') }}" class="inline-block bg-brand-500 hover:bg-brand-600 text-white font-bold py-3 px-8 rounded-full shadow-lg transition-colors">
                    Start Shopping
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
