@extends('layouts.frontend')

@section('title', $product->name . ' - Bagru / Buyora')

@section('content')
<div class="bg-white pb-16">
    <!-- Breadcrumbs -->
    <div class="border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex text-sm font-medium text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-brand-600 transition">Home</a>
                <span class="mx-2">/</span>
                @if($product->category)
                    <a href="#" class="hover:text-brand-600 transition">{{ $product->category->name }}</a>
                    <span class="mx-2">/</span>
                @endif
                <span class="text-gray-900 line-clamp-1">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12" x-data="productVariantData()">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Left: Product Gallery -->
            <div class="flex flex-col gap-4">
                <div class="aspect-[4/5] bg-gray-100 rounded-2xl overflow-hidden relative border border-gray-100">
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                        @if($product->is_featured)
                            <span class="bg-brand-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md uppercase tracking-wider">Featured</span>
                        @endif
                        @foreach($product->tags as $tag)
                            <span class="bg-gray-900 text-white text-[10px] font-bold px-2 py-1 rounded-sm uppercase tracking-wider shadow-sm">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                    
                    <!-- Main Image -->
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800&h=1000&fit=crop' }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
                <!-- Thumbnails -->
                <div class="grid grid-cols-4 gap-4">
                    @if($product->images && is_array($product->images))
                        @foreach($product->images as $img)
                            <button class="aspect-[4/5] bg-gray-100 rounded-xl overflow-hidden border-2 border-transparent hover:border-brand-300 transition-colors cursor-pointer">
                                <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    @else
                        <button class="aspect-[4/5] bg-gray-100 rounded-xl overflow-hidden border-2 border-brand-500 cursor-pointer">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=200&h=250&fit=crop' }}" class="w-full h-full object-cover">
                        </button>
                    @endif
                </div>
            </div>

            <!-- Right: Product Info -->
            <div class="flex flex-col">
                <!-- Brand & Title -->
                <div class="mb-6">
                    @if($product->brand)
                        <span class="text-sm font-bold text-brand-600 uppercase tracking-widest">{{ $product->brand->name }}</span>
                    @endif
                    <h1 class="text-3xl lg:text-4xl font-serif font-bold text-gray-900 mt-2 tracking-tight leading-tight">{{ $product->name }}</h1>
                    
                    <!-- Ratings Dummy -->
                    <div class="flex items-center gap-4 mt-3">
                        <div class="flex items-center text-yellow-400">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <span class="text-sm font-medium text-gray-500 underline">{{ $product->reviews->count() }} Reviews</span>
                    </div>
                </div>

                <!-- Price -->
                <div class="mb-6 flex items-end gap-3">
                    <span class="text-3xl font-bold text-gray-900">₹<span x-text="formatPrice(currentPrice)"></span></span>
                    <template x-if="currentComparePrice && currentComparePrice > currentPrice">
                        <div class="flex items-end gap-3">
                            <span class="text-xl text-gray-400 line-through mb-1">₹<span x-text="formatPrice(currentComparePrice)"></span></span>
                            <span class="text-sm font-bold text-green-600 mb-1.5">(Save <span x-text="Math.round(((currentComparePrice - currentPrice) / currentComparePrice) * 100)"></span>%)</span>
                        </div>
                    </template>
                </div>
                
                <!-- Short Description & SKU -->
                <div class="mb-8">
                    @if($product->short_description)
                        <p class="text-gray-600 text-sm leading-relaxed mb-4">{{ $product->short_description }}</p>
                    @endif
                    <div class="flex items-center gap-4 text-sm font-medium">
                        <span class="text-gray-500">SKU: <span class="text-gray-900" x-text="currentSku || 'N/A'"></span></span>
                        <div class="w-1 h-1 rounded-full bg-gray-300"></div>
                        <template x-if="!isOutOfStock">
                            <span class="text-green-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                In Stock <span x-show="currentStock > 0" x-text="'(' + currentStock + ')'"></span>
                            </span>
                        </template>
                        <template x-if="isOutOfStock">
                            <span class="text-red-500 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Out of Stock
                            </span>
                        </template>
                    </div>
                </div>

                <div class="w-full h-px bg-gray-100 mb-8"></div>

                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="variant_id" x-bind:value="selectedVariant ? selectedVariant.id : ''">
                    
                    <!-- Dynamic Variants -->
                    @if(isset($availableAttributes) && count($availableAttributes) > 0)
                        @foreach($availableAttributes as $attributeName => $values)
                            <div class="mb-6">
                                <div class="flex justify-between mb-2">
                                    <label class="text-sm font-bold text-gray-900 uppercase tracking-widest">{{ $attributeName }}</label>
                                </div>
                                <div class="flex flex-wrap gap-3">
                                    @foreach($values as $value)
                                        <label class="cursor-pointer">
                                            <input type="radio" 
                                                   name="attribute_{{ Str::slug($attributeName) }}" 
                                                   class="peer sr-only" 
                                                   value="{{ $value }}"
                                                   x-model="selectedAttributes['{{ $attributeName }}']"
                                                   @change="findVariant()">
                                            <div class="px-5 py-2.5 rounded-lg border-2 border-gray-200 peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700 font-bold transition-all">
                                                {{ $value }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <!-- Quantity & Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 mb-8">
                        <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden sm:w-32" :class="isOutOfStock ? 'opacity-50 pointer-events-none' : ''">
                            <button type="button" @click="if(quantity > 1) quantity--" class="w-10 h-12 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">-</button>
                            <input type="number" name="quantity" x-model="quantity" min="1" :max="currentStock > 0 ? currentStock : 1" class="w-full h-12 text-center font-bold text-gray-900 border-x border-gray-200 focus:ring-0 appearance-none bg-white">
                            <button type="button" @click="if(quantity < currentStock) quantity++" class="w-10 h-12 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition-colors">+</button>
                        </div>
                        
                        <button type="submit" 
                                :disabled="isOutOfStock"
                                :class="isOutOfStock ? 'bg-gray-400 cursor-not-allowed' : 'bg-brand-500 hover:bg-brand-600 shadow-brand-500/30'"
                                class="flex-1 text-white font-bold h-12 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span x-text="isOutOfStock ? 'Out of Stock' : 'Add to Bag'"></span>
                        </button>
                        
                        <button type="submit" formaction="{{ route('wishlist.toggle') }}" class="w-12 h-12 rounded-xl border-2 border-gray-200 flex items-center justify-center text-gray-400 hover:text-brand-500 hover:border-brand-500 hover:bg-brand-50 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>
                    </div>
                </form>

                <!-- Perks -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700">100% Authentic</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700">Free Shipping</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700">Easy Returns</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-50 flex items-center justify-center text-brand-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <span class="text-sm font-bold text-gray-700">Secure Checkout</span>
                    </div>
                </div>

                <!-- Tabs (Description / Shipping) -->
                <div class="border border-gray-200 rounded-xl overflow-hidden">
                    <div class="flex border-b border-gray-200 bg-gray-50">
                        <button class="flex-1 py-3 text-sm font-bold text-brand-600 border-b-2 border-brand-500">Description</button>
                        <button class="flex-1 py-3 text-sm font-bold text-gray-500 hover:text-gray-900 border-b-2 border-transparent transition-colors">Specifications</button>
                    </div>
                    <div class="p-6">
                        <div class="prose prose-sm text-gray-600">
                            {!! $product->description ?? 'No description available for this beautiful piece.' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($product->relatedProducts->count() > 0)
    <div class="bg-brand-50 py-16 mt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-frontend.section-title title="You May Also Like" subtitle="Handpicked styling options" />
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
                @foreach($product->relatedProducts as $related)
                    @php
                        // Convert to mock array format for the component
                        $mockRelated = [
                            'id' => $related->id,
                            'name' => $related->name,
                            'price' => $related->price,
                            'original' => $related->compare_at_price,
                            'image' => $related->image ? asset('storage/' . $related->image) : 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500&h=600&fit=crop'
                        ];
                    @endphp
                    <x-frontend.product-card :product="$mockRelated" />
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('productVariantData', () => ({
        variants: @json($variantsData ?? []),
        selectedAttributes: {},
        selectedVariant: null,
        quantity: 1,

        init() {
            if (this.variants.length > 0) {
                this.selectedVariant = this.variants[0];
                this.selectedAttributes = { ...this.selectedVariant.attributes };
            }
        },

        get currentPrice() {
            return this.selectedVariant ? this.selectedVariant.price : {{ (float) ($product->price ?? 0) }};
        },

        get currentComparePrice() {
            return this.selectedVariant ? this.selectedVariant.compare_at_price : {{ (float) ($product->compare_at_price ?? 0) }};
        },

        get currentSku() {
            return this.selectedVariant ? this.selectedVariant.sku : '{{ $product->sku }}';
        },

        get currentStock() {
            return this.selectedVariant ? this.selectedVariant.quantity : {{ (int) ($product->quantity ?? 0) }};
        },

        get currentStockStatus() {
            return this.selectedVariant ? this.selectedVariant.stock_status : '{{ $product->stock_status ?? "in_stock" }}';
        },

        get currentImage() {
            return (this.selectedVariant && this.selectedVariant.image) ? this.selectedVariant.image : '{{ $product->image ? asset("storage/" . $product->image) : "https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800&h=1000&fit=crop" }}';
        },

        get isOutOfStock() {
            return this.currentStockStatus === 'out_of_stock' || this.currentStock <= 0;
        },

        findVariant() {
            const found = this.variants.find(v => {
                for (const [key, val] of Object.entries(this.selectedAttributes)) {
                    if (v.attributes[key] !== val) return false;
                }
                return true;
            });
            this.selectedVariant = found || null;
            if (this.selectedVariant && this.quantity > this.selectedVariant.quantity && this.selectedVariant.quantity > 0) {
                this.quantity = this.selectedVariant.quantity;
            }
            if (this.quantity < 1) this.quantity = 1;
        },

        formatPrice(price) {
            if (price == null || price === 0) return '';
            return new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 }).format(price);
        }
    }));
});
</script>
@endpush
@endsection
