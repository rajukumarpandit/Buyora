@extends('layouts.frontend')

@section('title', 'Checkout - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 tracking-tight mb-8">Checkout</h1>

        @if(session('error'))
            <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-100 mb-6 font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-100 mb-6">
                <ul class="list-disc list-inside font-medium text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left: Billing/Shipping Details -->
                <div class="lg:col-span-7 xl:col-span-8 space-y-6">
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold font-serif text-gray-900 mb-6">Shipping Information</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @php
                                $nameParts = auth()->check() ? explode(' ', auth()->user()->name, 2) : [];
                                $firstName = old('first_name', $nameParts[0] ?? '');
                                $lastName = old('last_name', $nameParts[1] ?? '');
                            @endphp
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">First Name *</label>
                                <input type="text" name="first_name" value="{{ $firstName }}" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Last Name *</label>
                                <input type="text" name="last_name" value="{{ $lastName }}" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number *</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Street Address *</label>
                                <input type="text" name="address" value="{{ old('address') }}" required placeholder="House number and street name" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Town / City *</label>
                                <input type="text" name="city" value="{{ old('city') }}" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">State *</label>
                                <input type="text" name="state" value="{{ old('state') }}" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">ZIP / Postal Code *</label>
                                <input type="text" name="zip" value="{{ old('zip') }}" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-lg p-3 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold font-serif text-gray-900 mb-6">Payment Method</h2>
                        
                        <div class="space-y-4">
                            <label class="flex items-start gap-4 p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                                <input type="radio" name="payment_method" value="card" checked class="mt-1 w-4 h-4 text-brand-600 focus:ring-brand-500">
                                <div>
                                    <span class="block font-bold text-gray-900 mb-1">Credit / Debit Card (Stripe)</span>
                                    <span class="block text-sm text-gray-500">Pay securely using your credit or debit card. (Placeholder)</span>
                                </div>
                            </label>
                            
                            <label class="flex items-start gap-4 p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 transition-colors">
                                <input type="radio" name="payment_method" value="cod" class="mt-1 w-4 h-4 text-brand-600 focus:ring-brand-500">
                                <div>
                                    <span class="block font-bold text-gray-900 mb-1">Cash on Delivery</span>
                                    <span class="block text-sm text-gray-500">Pay with cash upon delivery.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div class="lg:col-span-5 xl:col-span-4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                        <h2 class="text-xl font-bold font-serif text-gray-900 mb-6 border-b border-gray-100 pb-4">Your Order</h2>
                        
                        <div class="space-y-4 mb-6 max-h-[300px] overflow-y-auto pr-2 hide-scrollbar">
                            @foreach($cart as $item)
                                <div class="flex gap-4 items-center">
                                    <div class="w-16 h-16 shrink-0 bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                                        <img src="{{ $item['image'] }}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-bold text-gray-900 truncate">{{ $item['name'] }}</h4>
                                        <p class="text-xs text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                    </div>
                                    <div class="text-sm font-bold text-gray-900 shrink-0">
                                        ₹{{ number_format($item['price'] * $item['quantity']) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-100 pt-4 space-y-4 text-sm font-medium text-gray-500 mb-6">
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

                        <button type="submit" class="w-full block text-center bg-brand-500 hover:bg-brand-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-brand-500/30 transition-colors">
                            Place Order
                        </button>
                        
                        <p class="text-xs text-center text-gray-400 mt-4 flex items-center justify-center gap-1">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            256-bit Secure Encrypted Checkout
                        </p>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
