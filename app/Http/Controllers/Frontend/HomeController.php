<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Coupon Tickers (Static for now, can be moved to Settings/DB later)
        $couponTickersList = [
            '🔥 Use Code BAGRU_PRIME200 for ₹200 Off on 1st Order! 🔥',
            '🚚 Free Express Delivery on orders above ₹999!',
            '⚡ Flash Sale: Extra 10% Off on HDFC Cards ⚡',
            '🎉 Buy 1 Get 1 Free on Select Bestsellers! 🎉'
        ];

        // 2. Promo Banner Slider (Static for now)
        $bannersList = [
            ['title' => 'Festive Collections \'26', 'subtitle' => 'Exquisite Handcrafted Designs', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?auto=format&fit=crop&w=1200&q=80'],
            ['title' => 'Royal Couture', 'subtitle' => 'Traditional Heritage Weaves', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=1200&q=80'],
            ['title' => 'Sangeet Special', 'subtitle' => 'Glamorous Abaya Style Suits', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=1200&q=80'],
        ];

        // 3. Bank Offers Ticker
        $bankOffersList = [
            ['text' => '10% Instant Discount on HDFC Cards', 'code' => 'HDFC10'],
            ['text' => 'Flat ₹500 off on ICICI Credit Cards', 'code' => 'ICICI500'],
            ['text' => '5% Cashback on Bagru Prime Axis Card', 'code' => 'AXIS5']
        ];

        // 4. Shop by Category - Pinned (Dynamic)
        $categoriesList = Category::where('status', 'active')->where('is_featured', 1)->take(10)->get()->map(function($cat) {
            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'image' => $cat->image ? asset('storage/' . $cat->image) : 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&h=400&fit=crop'
            ];
        })->toArray();

        if (empty($categoriesList)) {
            $categoriesList = [
                ['name' => 'Sarees', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&h=400&fit=crop'],
                ['name' => 'Lehengas', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=400&fit=crop'],
                ['name' => 'Salwar Kameez', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=400&h=400&fit=crop'],
                ['name' => 'Indowestern', 'image' => 'https://images.unsplash.com/photo-1605763240000-7e93b172d754?w=400&h=400&fit=crop'],
            ];
        }

        // 5. Flash Deals (Dynamic: Featured Products)
        $flashSaleList = Product::where('status', 'active')->where('is_featured', 1)->take(6)->get()->map(function($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'price' => $p->price,
                'original' => $p->compare_at_price,
                'discount' => $p->compare_at_price > $p->price ? round((($p->compare_at_price - $p->price) / $p->compare_at_price) * 100) . '% OFF' : null,
                'image' => $p->image ? asset('storage/' . $p->image) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&h=600&fit=crop'
            ];
        })->toArray();

        if (empty($flashSaleList)) {
            $flashSaleList = [
                ['id' => 1, 'name' => 'Velvet Embroidered Lehenga', 'discount' => '60% OFF', 'price' => 12499, 'original' => 31249, 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Heavy Zari Silk Saree', 'discount' => '50% OFF', 'price' => 8999, 'original' => 17998, 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Designer Kurta Set', 'discount' => '75% OFF', 'price' => 2499, 'original' => 9996, 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=500&h=600&fit=crop'],
            ];
        }

        // 6. Categories to Bag (Static for now)
        $categoriesToBagList = [
            ['name' => 'Dresses', 'offer' => 'Min 40% Off', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=500&fit=crop'],
            ['name' => 'Tops', 'offer' => 'Under ₹399', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=400&h=500&fit=crop'],
            ['name' => 'Sarees', 'offer' => 'Flat 50% Off', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&h=500&fit=crop'],
            ['name' => 'Kurtas', 'offer' => 'Min 60% Off', 'image' => 'https://images.unsplash.com/photo-1605763240000-7e93b172d754?w=400&h=500&fit=crop'],
            ['name' => 'Jeans', 'offer' => 'Under ₹999', 'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400&h=500&fit=crop'],
            ['name' => 'Heels', 'offer' => 'Min 30% Off', 'image' => 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=400&h=500&fit=crop'],
        ];

        // 7. Top Brands Spotlight (Dynamic)
        $topBrandsList = Brand::where('status', 'active')->where('is_featured', 1)->take(10)->get()->map(function($brand) {
            return [
                'id' => $brand->id,
                'name' => $brand->name,
                'logo' => $brand->image ? asset('storage/' . $brand->image) : 'https://placehold.co/200x100/f8fafc/475569?text=' . urlencode($brand->name)
            ];
        })->toArray();

        if (empty($topBrandsList)) {
            $topBrandsList = [
                ['name' => 'Biba', 'logo' => 'https://placehold.co/200x100/f8fafc/475569?text=Biba'],
                ['name' => 'W', 'logo' => 'https://placehold.co/200x100/f8fafc/475569?text=W'],
                ['name' => 'Aurelia', 'logo' => 'https://placehold.co/200x100/f8fafc/475569?text=Aurelia'],
                ['name' => 'Global Desi', 'logo' => 'https://placehold.co/200x100/f8fafc/475569?text=Global+Desi'],
                ['name' => 'FabIndia', 'logo' => 'https://placehold.co/200x100/f8fafc/475569?text=FabIndia'],
            ];
        }

        // 8. Unmissable Offers (Static)
        $topOffersList = [
            ['title' => 'Min. 50% Off', 'subtitle' => 'On Bridal Wear', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=400&fit=crop'],
            ['title' => 'Under ₹999', 'subtitle' => 'Daily Ethnic Wear', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=600&h=400&fit=crop'],
        ];

        // 9. Shop By Role (Static)
        $rolesList = [
            ['name' => 'Bride', 'desc' => 'Wedding Shop for Bride', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=600&fit=crop'],
            ['name' => 'Mother of the Bride', 'desc' => 'Wedding Shop for Mom', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=400&h=600&fit=crop'],
            ['name' => 'Bridesmaids', 'desc' => 'Bridesmaids Edit', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&h=600&fit=crop'],
            ['name' => 'Groom', 'desc' => 'Wedding Shop for Groom', 'image' => 'https://images.unsplash.com/photo-1617351659281-b55d7f1d5203?w=400&h=600&fit=crop'],
        ];

        // 10. The Budget Zone
        $budgetZoneList = ['Under ₹499', 'Under ₹999', 'Under ₹1499', 'Under ₹1999', 'Under ₹2499', 'Under ₹2999'];

        // 11. Crazy Deals
        $crazyDealsList = [
            ['title' => 'FLAT 60% OFF', 'subtitle' => 'On Bestselling Kurtas'],
            ['title' => 'BUY 1 GET 1', 'subtitle' => 'On Trendy Tops'],
            ['title' => 'UNDER ₹499', 'subtitle' => 'Steal Deals'],
            ['title' => 'MIN 50% OFF', 'subtitle' => 'On Premium Wear'],
        ];

        // 12. USPS Highlights
        $uspsList = [
            ['title' => 'SIGN UP', 'desc' => 'Get US$10 off*'],
            ['title' => 'JUST ARRIVED', 'desc' => 'Stylish Trends'],
            ['title' => 'READY TO SHIP', 'desc' => 'Save your Time'],
            ['title' => 'BESTSELLERS', 'desc' => 'The Global Favs'],
        ];

        // 13. Fashion Stories (Dynamic Categories)
        $storiesList = Category::where('status', 'active')->inRandomOrder()->take(10)->get()->map(function($cat) {
            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'image' => $cat->image ? asset('storage/' . $cat->image) : 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200&h=200&fit=crop'
            ];
        })->toArray();

        if (empty($storiesList)) {
            $storiesList = [
                ['name' => 'Silk Sarees', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200&h=200&fit=crop'],
                ['name' => 'Lehenga Sets', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=200&h=200&fit=crop'],
                ['name' => 'Groom Couture', 'image' => 'https://images.unsplash.com/photo-1617351659281-b55d7f1d5203?w=200&h=200&fit=crop'],
                ['name' => 'Designer Kurtis', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=200&h=200&fit=crop'],
                ['name' => 'Fusion Wear', 'image' => 'https://images.unsplash.com/photo-1605763240000-7e93b172d754?w=200&h=200&fit=crop'],
            ];
        }

        // 14. Trending Now (Dynamic: Best selling/Latest)
        $trendingList = Product::where('status', 'active')->orderBy('id', 'desc')->take(10)->get()->map(function($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'price' => $p->price,
                'original' => $p->compare_at_price,
                'image' => $p->image ? asset('storage/' . $p->image) : 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500&h=600&fit=crop'
            ];
        })->toArray();

        if (empty($trendingList)) {
            $trendingList = [
                ['id' => 1, 'name' => 'Peach Silk Banarasi Saree', 'price' => 7200, 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Gold Embroidered Sherwani', 'price' => 18500, 'image' => 'https://images.unsplash.com/photo-1617351659281-b55d7f1d5203?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Emerald Green Anarkali Suit', 'price' => 4990, 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Pink Georgette Lehenga Choli', 'price' => 11200, 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&h=600&fit=crop'],
            ];
        }

        // 15. Shop by Celebration
        $celebrationsList = [
            ['title' => 'Sangeet Night Looks', 'desc' => 'Abaya Style Suits & Lehengas', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=800&fit=crop'],
            ['title' => 'Cocktail Party Looks', 'desc' => 'Shimmer & Sequin Work', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=600&h=800&fit=crop'],
            ['title' => 'Mehendi Function', 'desc' => 'Green Lehengas & Sets', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=600&h=800&fit=crop'],
            ['title' => 'Haldi Looks', 'desc' => 'Yellow & Mustard Pakistani Suits', 'image' => 'https://images.unsplash.com/photo-1605763240000-7e93b172d754?w=600&h=800&fit=crop'],
        ];

        // 16. Shop The Look
        $shopTheLookList = [
            ['title' => 'The Royal Bride', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=800&h=1000&fit=crop'],
            ['title' => 'Festive Kurta Set', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=800&h=1000&fit=crop'],
        ];

        // 17. Shop By Occasion
        $occasionsList = [
            ['name' => 'Wedding', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=400&fit=crop'],
            ['name' => 'Haldi', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=400&h=400&fit=crop'],
            ['name' => 'Mehendi', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&h=400&fit=crop'],
            ['name' => 'Party', 'image' => 'https://images.unsplash.com/photo-1605763240000-7e93b172d754?w=400&h=400&fit=crop'],
        ];

        // 18. Handpicked Collections
        $handpickedList = [
            ['title' => 'Bridal Legacy', 'desc' => 'Bridal Lehengas in Sequin, Resham & Zari', 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=600&fit=crop'],
            ['title' => 'Threads of Belonging', 'desc' => 'Traditional Resham & Zari Sarees', 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=600&h=600&fit=crop'],
            ['title' => 'Designer Closet', 'desc' => 'Sarees, Suits & Premium Menswear', 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=600&h=600&fit=crop'],
        ];

        // 22. Explore New Arrivals (Dynamic)
        $productsList = Product::where('status', 'active')->latest()->take(10)->get()->map(function($p) {
            return [
                'id' => $p->id,
                'name' => $p->name,
                'price' => $p->price,
                'original' => $p->compare_at_price,
                'image' => $p->image ? asset('storage/' . $p->image) : 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&h=600&fit=crop'
            ];
        })->toArray();

        if (empty($productsList)) {
            $productsList = [
                ['id' => 1, 'name' => 'Mint Green Embroidered Georgette Saree', 'price' => 5999, 'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Royal Blue Sequined Silk Lehenga', 'price' => 14450, 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Floral Print Kurta Set with Dupatta', 'price' => 3200, 'image' => 'https://images.unsplash.com/photo-1583391733958-d25e07fac044?w=500&h=600&fit=crop'],
                ['id' => 1, 'name' => 'Gold Plated Kundan Bridal Choker', 'price' => 8499, 'image' => 'https://images.unsplash.com/photo-1599643478514-4a4e06180a3a?w=500&h=600&fit=crop'],
            ];
        }

        return view('frontend.home', compact(
            'couponTickersList',
            'bannersList',
            'bankOffersList',
            'categoriesList',
            'flashSaleList',
            'categoriesToBagList',
            'topBrandsList',
            'topOffersList',
            'rolesList',
            'budgetZoneList',
            'crazyDealsList',
            'uspsList',
            'storiesList',
            'trendingList',
            'celebrationsList',
            'shopTheLookList',
            'occasionsList',
            'handpickedList',
            'productsList'
        ));
    }
}

