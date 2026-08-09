@extends('layouts.frontend')

@section('title', 'Your Wishlist - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex items-end justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 tracking-tight">Your Wishlist</h1>
            <span class="text-gray-500 font-medium">{{ $wishlistItems->count() }} Items</span>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-xl border border-green-100 mb-6 font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($wishlistItems->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
                @foreach($wishlistItems as $product)
                    @php
                        // Map to mock array format for the component, real app will use eloquent model directly if component is updated
                        $mockProduct = [
                            'id' => $product->id,
                            'name' => $product->name,
                            'price' => $product->price,
                            'original' => $product->sale_price,
                            'image' => $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&h=600&fit=crop'
                        ];
                    @endphp
                    <div class="relative group">
                        <x-frontend.product-card :product="$mockProduct" />
                        
                        <!-- Remove from wishlist overlay button -->
                        <form action="{{ route('wishlist.toggle') }}" method="POST" class="absolute top-2 right-2 z-20 opacity-0 group-hover:opacity-100 transition-opacity">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="bg-white hover:bg-red-50 text-red-500 rounded-full p-2 shadow-md transition-colors" title="Remove from wishlist">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white p-12 rounded-2xl shadow-sm border border-gray-100 text-center">
                <div class="w-24 h-24 bg-brand-50 rounded-full flex items-center justify-center mx-auto mb-6 text-brand-500">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h2 class="text-2xl font-serif font-bold text-gray-900 mb-2">Your wishlist is empty</h2>
                <p class="text-gray-500 mb-8">Save items you love here to shop them later.</p>
                <a href="{{ route('home') }}" class="inline-block bg-brand-500 hover:bg-brand-600 text-white font-bold py-3 px-8 rounded-full shadow-lg transition-colors">
                    Explore Collections
                </a>
            </div>
        @endif

    </div>
</div>
@endsection
