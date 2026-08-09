@props(['product', 'flash' => false])

<div class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full">
    <!-- Image -->
    <div class="relative aspect-[4/5] bg-gray-100 overflow-hidden">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
        
        <!-- Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-2">
            @if(isset($product['discount']))
                <span class="bg-brand-500 text-white text-[10px] font-bold px-2 py-1 rounded-sm uppercase tracking-wider shadow-sm">
                    {{ $product['discount'] }}
                </span>
            @endif
            @if($flash)
                <span class="bg-gray-900 text-white text-[10px] font-bold px-2 py-1 rounded-sm uppercase tracking-wider shadow-sm flex items-center gap-1">
                    <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/></svg>
                    Flash Deal
                </span>
            @endif
        </div>

        <!-- Wishlist Button -->
        <form action="{{ route('wishlist.toggle') }}" method="POST" class="absolute top-3 right-3 z-10">
            @csrf
            @if(isset($product['id']))
                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
            @else
                <input type="hidden" name="product_id" value="1">
            @endif
            <button type="submit" class="p-2 bg-white/80 hover:bg-white text-gray-400 hover:text-brand-500 rounded-full backdrop-blur-sm shadow-sm transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </button>
        </form>

        <!-- Quick Add (Visible on Hover) -->
        <div class="absolute bottom-3 inset-x-3 translate-y-full opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
            <button class="w-full bg-white/90 hover:bg-white text-gray-900 text-sm font-bold py-2.5 rounded-lg shadow-lg backdrop-blur-sm transition-colors cursor-pointer flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Add to Bag
            </button>
        </div>
    </div>

    <!-- Details -->
    <div class="p-4 flex flex-col flex-grow">
        <h3 class="text-sm font-semibold text-gray-900 line-clamp-2 leading-snug group-hover:text-brand-600 transition-colors">
            <a href="{{ isset($product['id']) ? route('product.show', $product['id']) : '#' }}" class="after:absolute after:inset-0">
                {{ $product['name'] }}
            </a>
        </h3>
        
        <div class="mt-auto pt-3 flex items-center gap-2">
            <span class="text-base font-bold text-gray-900">₹{{ number_format($product['price']) }}</span>
            @if(isset($product['original']))
                <span class="text-xs text-gray-400 line-through">₹{{ number_format($product['original']) }}</span>
            @endif
        </div>
    </div>
</div>
