@extends('layouts.frontend')

@section('content')

    <!-- 1. Coupon Tickers -->
    <x-frontend.ticker-tape :items="$couponTickersList" type="dark" />

    <!-- 2. Promo Banner Slider -->
    <div class="swiper banner-swiper w-full bg-gray-100">
        <div class="swiper-wrapper">
            @foreach($bannersList as $banner)
                <div class="swiper-slide relative aspect-[2/1] md:aspect-[3/1] lg:aspect-[4/1] w-full flex items-center justify-center">
                    <img src="{{ $banner['image'] }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/40"></div>
                    <div class="relative z-10 text-center px-4">
                        <h2 class="text-3xl md:text-5xl lg:text-7xl font-serif font-bold text-white mb-2 md:mb-4 tracking-tighter drop-shadow-lg">{{ $banner['title'] }}</h2>
                        <p class="text-sm md:text-xl text-gray-100 font-medium mb-6 md:mb-8 drop-shadow">{{ $banner['subtitle'] }}</p>
                        <a href="#" class="inline-block bg-white text-gray-900 font-bold px-8 py-3 rounded-full hover:bg-brand-500 hover:text-white transition-colors duration-300 shadow-xl">Shop Collection</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next !text-white after:!text-2xl hidden md:flex"></div>
        <div class="swiper-button-prev !text-white after:!text-2xl hidden md:flex"></div>
    </div>

    <!-- 3. Bank Offers Ticker -->
    <x-frontend.ticker-tape :items="$bankOffersList" type="light" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-20">

        <!-- 13. Fashion Stories (Moved up near top like IG) -->
        <section>
            <div class="flex overflow-x-auto hide-scrollbar gap-4 md:gap-6 pb-4">
                @foreach($storiesList as $story)
                    <x-frontend.story-bubble :story="$story" />
                @endforeach
            </div>
        </section>

        <!-- 4. Shop by Category - Pinned -->
        <section>
            <x-frontend.section-title title="Shop By Category" subtitle="Find your perfect style" actionText="View All" />
            <div class="flex overflow-x-auto hide-scrollbar gap-4 md:gap-8 pb-4 snap-x">
                @foreach($categoriesList as $category)
                    <div class="snap-start shrink-0">
                        <x-frontend.category-circle :item="$category" />
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 5. Flash Deals -->
        <section class="bg-brand-50 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-12 rounded-3xl">
            <x-frontend.section-title title="⚡ Flash Deals" subtitle="Hurry, deals end soon!" actionText="View All Deals" />
            <div class="swiper product-slider">
                <div class="swiper-wrapper pb-12">
                    @foreach($flashSaleList as $product)
                        <div class="swiper-slide h-auto">
                            <x-frontend.product-card :product="$product" :flash="true" />
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination !bottom-0"></div>
            </div>
        </section>

        <!-- 6. Categories to Bag -->
        <section>
            <x-frontend.section-title title="Categories to Bag" subtitle="Unbelievable offers on top styles" />
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categoriesToBagList as $cat)
                    <a href="#" class="group relative rounded-2xl overflow-hidden aspect-[4/5] block">
                        <img src="{{ $cat['image'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-4 w-full">
                            <h3 class="text-white font-serif font-bold text-lg leading-tight">{{ $cat['name'] }}</h3>
                            <p class="text-brand-300 font-bold text-sm mt-1">{{ $cat['offer'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 8. Unmissable Offers -->
        <section>
            <x-frontend.section-title title="Unmissable Offers" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($topOffersList as $offer)
                    <a href="#" class="group relative rounded-2xl overflow-hidden aspect-[16/9] md:aspect-[21/9] block">
                        <img src="{{ $offer['image'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/30 group-hover:bg-black/40 transition-colors"></div>
                        <div class="absolute inset-0 flex flex-col justify-center items-center text-center p-6">
                            <h3 class="text-white font-bold text-3xl md:text-4xl drop-shadow-md tracking-tight">{{ $offer['title'] }}</h3>
                            <p class="text-white font-medium mt-2 drop-shadow-md text-lg">{{ $offer['subtitle'] }}</p>
                            <span class="mt-4 bg-white text-gray-900 font-bold px-6 py-2 rounded-full text-sm uppercase tracking-wider group-hover:bg-brand-500 group-hover:text-white transition-colors">Shop Now</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 7. Top Brands Spotlight -->
        <section>
            <x-frontend.section-title title="Top Brands Spotlight" />
            <div class="flex overflow-x-auto hide-scrollbar gap-4 pb-4">
                @foreach($topBrandsList as $brand)
                    <a href="#" class="shrink-0 w-32 md:w-48 bg-white border border-gray-100 rounded-xl p-4 hover:shadow-lg transition-shadow">
                        <img src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}" class="w-full h-auto mix-blend-multiply">
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 9. Shop By Role -->
        <section>
            <x-frontend.section-title title="Shop By Role" subtitle="Curated specifically for you" />
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($rolesList as $role)
                    <a href="#" class="group block text-center">
                        <div class="relative rounded-t-full rounded-b-2xl overflow-hidden aspect-[2/3] mb-3">
                            <img src="{{ $role['image'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 border border-white/20 rounded-t-full rounded-b-2xl"></div>
                        </div>
                        <h4 class="font-serif font-bold text-lg text-gray-900 group-hover:text-brand-600">{{ $role['name'] }}</h4>
                        <p class="text-xs text-gray-500 mt-1">{{ $role['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 10. The Budget Zone & 11. Crazy Deals -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <section class="bg-gray-900 text-white p-8 rounded-3xl relative overflow-hidden">
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-brand-500 rounded-full blur-3xl opacity-20"></div>
                <h2 class="text-3xl font-serif font-bold mb-6">The Budget Zone</h2>
                <div class="grid grid-cols-2 gap-4 relative z-10">
                    @foreach($budgetZoneList as $zone)
                        <a href="#" class="bg-white/10 hover:bg-white/20 border border-white/20 rounded-xl p-4 text-center backdrop-blur-sm transition-colors">
                            <span class="font-bold tracking-wider">{{ $zone }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="bg-brand-50 p-8 rounded-3xl border border-brand-100">
                <h2 class="text-3xl font-serif font-bold mb-6 text-brand-900">Crazy Deals</h2>
                <div class="grid grid-cols-2 gap-4">
                    @foreach($crazyDealsList as $deal)
                        <a href="#" class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md transition-shadow border border-gray-100 border-b-4 border-b-brand-500">
                            <h4 class="text-brand-600 font-bold text-lg md:text-xl">{{ $deal['title'] }}</h4>
                            <p class="text-xs text-gray-500 mt-1 uppercase tracking-wider">{{ $deal['subtitle'] }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- 12. USPS Highlights -->
        <section class="border-y border-gray-200 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 divide-x divide-gray-200">
                @foreach($uspsList as $usp)
                    <div class="text-center px-4">
                        <h4 class="font-bold text-gray-900 tracking-widest text-sm mb-1">{{ $usp['title'] }}</h4>
                        <p class="text-xs text-gray-500">{{ $usp['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 14. Trending Now -->
        <section>
            <x-frontend.section-title title="Trending Now" subtitle="Most loved styles this week" actionText="Explore All" />
            <div class="swiper product-slider">
                <div class="swiper-wrapper pb-12">
                    @foreach(array_slice($trendingList, 0, 8) as $product)
                        <div class="swiper-slide h-auto">
                            <x-frontend.product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination !bottom-0"></div>
            </div>
        </section>

        <!-- 15. Shop by Celebration & 16. Shop The Look -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <section class="lg:col-span-7">
                <x-frontend.section-title title="Shop By Celebration" />
                <div class="grid grid-cols-2 gap-4">
                    @foreach($celebrationsList as $celeb)
                        <a href="#" class="group block relative rounded-2xl overflow-hidden aspect-[3/4]">
                            <img src="{{ $celeb['image'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 p-5 w-full">
                                <h3 class="text-white font-serif font-bold text-xl">{{ $celeb['title'] }}</h3>
                                <p class="text-gray-300 text-sm mt-1">{{ $celeb['desc'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="lg:col-span-5">
                <x-frontend.section-title title="Shop The Look" />
                <div class="swiper single-slider rounded-2xl overflow-hidden shadow-lg h-[calc(100%-4rem)]">
                    <div class="swiper-wrapper">
                        @foreach($shopTheLookList as $look)
                            <div class="swiper-slide relative h-full">
                                <img src="{{ $look['image'] }}" class="absolute inset-0 w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/20"></div>
                                <div class="absolute bottom-8 inset-x-8 text-center bg-white/90 backdrop-blur p-4 rounded-xl">
                                    <h3 class="font-serif font-bold text-xl text-gray-900">{{ $look['title'] }}</h3>
                                    <a href="#" class="text-sm font-bold text-brand-600 mt-2 inline-block">Shop This Look →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination !bottom-2"></div>
                </div>
            </section>
        </div>

        <!-- 18. Handpicked Collections -->
        <section>
            <x-frontend.section-title title="Handpicked Collections" />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($handpickedList as $collection)
                    <a href="#" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="aspect-square relative overflow-hidden">
                            <img src="{{ $collection['image'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-6 text-center">
                            <h3 class="font-serif font-bold text-xl text-gray-900">{{ $collection['title'] }}</h3>
                            <p class="text-gray-500 text-sm mt-2">{{ $collection['desc'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 22. Explore New Arrivals (Infinite Grid) -->
        <section>
            <div class="text-center mb-10">
                <h2 class="text-3xl md:text-4xl font-bold font-serif text-gray-900 tracking-tight">Explore New Arrivals</h2>
                <p class="text-gray-500 mt-2">Discover the latest additions to our collection.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
                @foreach($productsList as $product)
                    <x-frontend.product-card :product="$product" />
                @endforeach
            </div>

            <div class="text-center mt-12">
                <button class="bg-gray-900 hover:bg-brand-600 text-white font-bold py-3 px-8 rounded-full shadow-lg transition-colors cursor-pointer">
                    Load More Styles
                </button>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Main Promo Banner
        new Swiper('.banner-swiper', {
            loop: true,
            effect: 'fade',
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });

        // Product Sliders (Flash Deals, Trending)
        const productSliders = document.querySelectorAll('.product-slider');
        productSliders.forEach(slider => {
            new Swiper(slider, {
                slidesPerView: 2,
                spaceBetween: 16,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                breakpoints: {
                    640: { slidesPerView: 3, spaceBetween: 20 },
                    1024: { slidesPerView: 4, spaceBetween: 24 },
                    1280: { slidesPerView: 5, spaceBetween: 24 },
                }
            });
        });

        // Single Image Slider (Shop the Look)
        new Swiper('.single-slider', {
            loop: true,
            autoplay: {
                delay: 4000,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    });
</script>
@endpush
