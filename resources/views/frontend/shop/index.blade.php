@extends('layouts.frontend')

@section('title', 'Shop - Bagru / Buyora')

@section('content')
<div class="bg-brand-50/50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-serif font-bold text-gray-900 mb-2">Shop Our Collection</h1>
        <p class="text-gray-600">Discover premium fashion and luxury wear.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-1/4">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                <h3 class="text-lg font-bold mb-4 font-serif">Categories</h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('shop.index') }}" class="text-gray-600 hover:text-brand-600 font-medium {{ !request('category') ? 'text-brand-600 font-bold' : '' }}">All Products</a>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="text-gray-600 hover:text-brand-600 font-medium {{ request('category') == $category->id ? 'text-brand-600 font-bold' : '' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <hr class="my-6 border-gray-100">

                <h3 class="text-lg font-bold mb-4 font-serif">Sort By</h3>
                <form action="{{ route('shop.index') }}" method="GET" id="sortForm">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <select name="sort" class="w-full bg-gray-50 border border-gray-200 text-gray-700 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-brand-500" onchange="document.getElementById('sortForm').submit()">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </aside>

        <!-- Product Grid -->
        <main class="w-full lg:w-3/4">
            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 hover:shadow-xl transition-shadow group relative flex flex-col h-full">
                            
                            <!-- Wishlist Toggle -->
                            @auth
                                <form action="{{ route('wishlist.toggle') }}" method="POST" class="absolute top-6 right-6 z-10">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="p-2 bg-white rounded-full text-gray-400 hover:text-brand-500 shadow hover:shadow-md transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    </button>
                                </form>
                            @endauth

                            <a href="{{ route('product.show', $product->id) }}" class="block mb-4 overflow-hidden rounded-xl bg-gray-50 aspect-[4/5]">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-col flex-grow">
                                @if($product->brand)
                                    <p class="text-xs text-brand-600 font-bold uppercase tracking-wider mb-1">{{ $product->brand->name }}</p>
                                @endif
                                <h3 class="text-gray-900 font-semibold mb-2 line-clamp-2"><a href="{{ route('product.show', $product->id) }}" class="hover:text-brand-600 transition">{{ $product->name }}</a></h3>
                                
                                <div class="mt-auto pt-4 flex items-center justify-between">
                                    <div>
                                        <span class="text-lg font-bold text-gray-900">₹{{ number_format($product->price, 2) }}</span>
                                        @if($product->compare_at_price > $product->price)
                                            <span class="text-xs text-gray-400 line-through ml-2">₹{{ number_format($product->compare_at_price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <h3 class="text-xl font-bold text-gray-900 font-serif mb-2">No products found</h3>
                    <p class="text-gray-500 mb-6">Try adjusting your filters or search terms.</p>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-brand-600 text-white font-bold px-6 py-2 rounded-full hover:bg-brand-700 transition">Clear Filters</a>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
