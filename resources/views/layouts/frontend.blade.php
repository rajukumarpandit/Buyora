<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bagru / Buyora - E-commerce Store')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#fdf2f8',
                            100: '#fce7f3',
                            200: '#fbcfe8',
                            300: '#f9a8d4',
                            400: '#f472b6',
                            500: '#ec4899', // Primary brand color
                            600: '#db2777',
                            700: '#be185d',
                            800: '#9d174d',
                            900: '#831843',
                        }
                    },
                    animation: {
                        'marquee': 'marquee 25s linear infinite',
                    },
                    keyframes: {
                        marquee: {
                            '0%': { transform: 'translateX(0%)' },
                            '100%': { transform: 'translateX(-100%)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

    <style>
        /* Hide scrollbar for horizontal scrolling containers */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Swiper custom pagination */
        .swiper-pagination-bullet-active {
            background-color: #ec4899 !important; /* brand-500 */
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased overflow-x-hidden">

    <!-- Header / Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <!-- Topbar for Offers (Example) -->
        <div class="bg-brand-900 text-white text-xs font-semibold tracking-wider text-center py-2 px-4 uppercase">
            Sign up now and get flat 10% off on your first order. <a href="#" class="underline hover:text-brand-200">Shop Now</a>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold font-serif tracking-tighter text-brand-900">BAGRU.</a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-sm font-semibold text-gray-700 hover:text-brand-600 transition">New In</a>
                    <a href="#" class="text-sm font-semibold text-gray-700 hover:text-brand-600 transition">Women</a>
                    <a href="#" class="text-sm font-semibold text-gray-700 hover:text-brand-600 transition">Men</a>
                    <a href="#" class="text-sm font-semibold text-gray-700 hover:text-brand-600 transition">Kids</a>
                    <a href="#" class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition">Sale</a>
                </nav>

                <!-- Search, Account, Cart Icons -->
                <div class="flex items-center gap-4">
                    <button class="text-gray-500 hover:text-brand-600 transition cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    @auth
                        <div class="relative group hidden sm:block">
                            <button class="text-gray-500 hover:text-brand-600 transition cursor-pointer flex items-center gap-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 overflow-hidden">
                                <div class="px-4 py-3 border-b border-gray-50 bg-gray-50/50">
                                    <p class="text-sm font-bold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                </div>
                                <a href="{{ route('user.profile.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-600 transition-colors">My Profile</a>
                                <a href="{{ route('user.orders.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-brand-50 hover:text-brand-600 transition-colors">My Orders</a>
                                <form action="{{ route('logout') }}" method="POST" class="block w-full border-t border-gray-50">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-500 hover:text-brand-600 transition cursor-pointer hidden sm:block">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                    @endauth
                    @php
                        $cartCount = app(\App\Application\Cart\Services\CartService::class)->getCartCount();
                    @endphp
                    <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-brand-600 transition cursor-pointer relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="absolute -top-1.5 -right-1.5 bg-brand-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8 border-t-4 border-brand-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="space-y-4">
                    <h3 class="text-2xl font-bold font-serif tracking-tighter">BAGRU.</h3>
                    <p class="text-sm text-gray-400">Discover the finest curated fashion and ethnic wear delivered right to your doorstep. Experience pure luxury.</p>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider mb-4">Shop</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-brand-400 transition">Women's Collection</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">Men's Wear</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">Bridal Couture</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">Accessories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider mb-4">Support</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('track-order.index') }}" class="hover:text-brand-400 transition">Track Order</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">Returns & Exchanges</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">Shipping Policy</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider mb-4">Newsletter</h4>
                    <p class="text-sm text-gray-400 mb-4">Subscribe to receive updates, access to exclusive deals, and more.</p>
                    <form class="flex">
                        <input type="email" placeholder="Enter your email" class="w-full px-4 py-2 bg-gray-800 text-white text-sm rounded-l-lg border-none focus:ring-1 focus:ring-brand-500 outline-none">
                        <button type="submit" class="bg-brand-600 hover:bg-brand-700 px-4 py-2 text-sm font-bold rounded-r-lg transition">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} Bagru / Buyora E-commerce. All rights reserved.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    
    <!-- Alpine.js (Optional, if we need it for mobile menu) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('scripts')
</body>
</html>
