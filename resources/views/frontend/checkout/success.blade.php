@extends('layouts.frontend')

@section('title', 'Order Success - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen flex items-center justify-center py-12">
    <div class="max-w-xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-8 md:p-12 rounded-3xl shadow-xl shadow-gray-200/50 text-center border border-gray-100">
            <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-8 text-green-500 shadow-inner">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
            </div>
            
            <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 mb-4 tracking-tight">Order Confirmed!</h1>
            
            <p class="text-gray-500 mb-2 font-medium">Thank you for your purchase.</p>
            <p class="text-gray-500 mb-8 font-medium">Your order number is <strong class="text-gray-900 text-lg ml-1">{{ session('order_number') }}</strong></p>
            
            <div class="bg-gray-50 rounded-xl p-6 mb-8 text-sm text-gray-600 text-left border border-gray-100">
                <p class="font-bold text-gray-900 mb-2 text-base">What's next?</p>
                <p class="mb-4">You will receive an email confirmation with your order details shortly.</p>
                <p>We'll notify you again when your order ships.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('shop.index') }}" class="inline-block bg-brand-500 hover:bg-brand-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-brand-500/30 transition-colors">
                    Continue Shopping
                </a>
                @auth
                <a href="{{ route('user.orders.index') }}" class="inline-block bg-white hover:bg-gray-50 text-gray-900 font-bold py-3 px-8 rounded-xl shadow-sm border border-gray-200 transition-colors">
                    View My Orders
                </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
