@extends('layouts.frontend')

@section('title', 'Track Order - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-16">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white p-8 sm:p-10 rounded-3xl shadow-sm border border-gray-100">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-6 text-brand-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                </div>
                <h1 class="text-3xl font-serif font-bold text-gray-900 tracking-tight mb-2">Track Your Order</h1>
                <p class="text-gray-500">Enter your order number and email address to track your shipment status.</p>
            </div>

            @if(session('error'))
                <div class="bg-red-50 text-red-700 p-4 rounded-xl border border-red-100 mb-6 font-medium text-sm text-center">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('track-order.track') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Order Number</label>
                    <input type="text" name="order_number" value="{{ old('order_number') }}" required placeholder="e.g. ORD-12345678" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl p-4 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email used during checkout" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl p-4 outline-none focus:ring-2 focus:ring-brand-500 transition-shadow">
                </div>
                
                <button type="submit" class="w-full block text-center bg-brand-500 hover:bg-brand-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-brand-500/30 transition-colors">
                    Track Order
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
