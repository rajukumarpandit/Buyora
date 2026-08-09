<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Load the wishlist and its items (assuming the user has a wishlist relationship or we query the table directly)
        // Since we have a wishlists table, let's find or create one for the user
        $wishlist = \DB::table('wishlists')->where('user_id', $user->id)->first();
        $wishlistItems = collect();

        if ($wishlist) {
            $productIds = \DB::table('wishlist_items')->where('wishlist_id', $wishlist->id)->pluck('product_id');
            $wishlistItems = Product::whereIn('id', $productIds)->get();
        }

        return view('frontend.wishlist.index', compact('wishlistItems'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $user = Auth::user();
        
        // Find or create wishlist
        $wishlist = \DB::table('wishlists')->where('user_id', $user->id)->first();
        if (!$wishlist) {
            $wishlistId = \DB::table('wishlists')->insertGetId([
                'user_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $wishlistId = $wishlist->id;
        }

        // Check if item exists
        $exists = \DB::table('wishlist_items')
            ->where('wishlist_id', $wishlistId)
            ->where('product_id', $request->product_id)
            ->first();

        if ($exists) {
            \DB::table('wishlist_items')
                ->where('wishlist_id', $wishlistId)
                ->where('product_id', $request->product_id)
                ->delete();
            $message = 'Removed from wishlist';
        } else {
            \DB::table('wishlist_items')->insert([
                'wishlist_id' => $wishlistId,
                'product_id' => $request->product_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $message = 'Added to wishlist';
        }

        return redirect()->back()->with('success', $message);
    }
}
