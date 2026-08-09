<?php

namespace App\Application\Cart\Services;

use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Get the current user's or guest's cart instance from the database.
     */
    protected function getCartInstance()
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        } else {
            // For guests, use the session ID.
            $sessionId = Session::getId();
            return Cart::firstOrCreate(['session_id' => $sessionId, 'user_id' => null]);
        }
    }

    /**
     * Get the cart items as an array structured like the old session cart.
     * This ensures frontend views don't break.
     */
    public function getCart()
    {
        $cartModel = $this->getCartInstance();
        $items = $cartModel->items()->with(['product', 'variant'])->get();
        
        $cart = [];
        foreach ($items as $item) {
            $cartItemId = $item->product_id . ($item->product_variant_id ? '_' . $item->product_variant_id : '');
            $cart[$cartItemId] = [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->product_variant_id,
                'name' => $item->name,
                'variant_name' => $item->variant_name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'image' => $item->image ?? 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=200&h=200&fit=crop',
            ];
        }
        return $cart;
    }

    public function addItem($productId, $quantity = 1, $variantId = null)
    {
        $cartModel = $this->getCartInstance();
        $product = Product::with('variants')->findOrFail($productId);
        
        $cartItem = $cartModel->items()
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            $price = $product->price;
            $variantName = null;

            if ($variantId && $product->type === 'variable') {
                $variant = $product->variants->where('id', $variantId)->first();
                if ($variant) {
                    $price = $variant->price ?? $product->price;
                    $attrs = $variant->attribute_values;
                    if (is_string($attrs)) {
                        $attrs = json_decode($attrs, true);
                    }
                    if (is_array($attrs)) {
                        $variantName = collect($attrs)->map(function ($value, $key) {
                            return is_string($key) ? "$key: $value" : $value;
                        })->implode(', ');
                    }
                }
            }

            $cartModel->items()->create([
                'product_id' => $productId,
                'product_variant_id' => $variantId,
                'name' => $product->name,
                'variant_name' => $variantName,
                'price' => $price,
                'quantity' => $quantity,
                'image' => $product->image ? asset('storage/' . $product->image) : null,
            ]);
        }
        
        return [
            'success' => true,
            'message' => 'Item added to cart successfully',
            'cart_count' => $this->getCartCount()
        ];
    }

    public function updateItem($cartItemIdStr, $quantity)
    {
        $cartModel = $this->getCartInstance();
        
        // $cartItemIdStr is like "1" or "1_2" (product_id + variant_id)
        $parts = explode('_', $cartItemIdStr);
        $productId = $parts[0];
        $variantId = $parts[1] ?? null;

        $cartItem = $cartModel->items()
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();
        
        if ($cartItem) {
            if ($quantity <= 0) {
                $cartItem->delete();
            } else {
                $cartItem->quantity = $quantity;
                $cartItem->save();
            }
        }
        
        return $this->getCartTotals();
    }

    public function removeItem($cartItemIdStr)
    {
        $cartModel = $this->getCartInstance();
        
        $parts = explode('_', $cartItemIdStr);
        $productId = $parts[0];
        $variantId = $parts[1] ?? null;

        $cartModel->items()
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->delete();
        
        return $this->getCartTotals();
    }

    public function clearCart()
    {
        $cartModel = $this->getCartInstance();
        $cartModel->items()->delete();
    }

    public function getCartCount()
    {
        $cartModel = $this->getCartInstance();
        return $cartModel->items()->sum('quantity');
    }

    public function getCartTotals()
    {
        $cart = $this->getCart();
        $subtotal = 0;
        
        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }
        
        $shipping = $subtotal > 999 ? 0 : 50; // Free shipping over 999
        $tax = $subtotal * 0.05; // 5% flat tax dummy logic
        $total = $subtotal + $shipping + $tax;

        return [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $total,
            'count' => $this->getCartCount()
        ];
    }

    public function mergeGuestCartIntoUserCart($user, $sessionId = null)
    {
        $sessionId = $sessionId ?: Session::getId();
        $guestCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
        
        if (!$guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $guestItem) {
            $existingItem = $userCart->items()
                ->where('product_id', $guestItem->product_id)
                ->where('product_variant_id', $guestItem->product_variant_id)
                ->first();

            if ($existingItem) {
                $existingItem->quantity += $guestItem->quantity;
                $existingItem->save();
                $guestItem->delete();
            } else {
                $guestItem->cart_id = $userCart->id;
                $guestItem->save();
            }
        }
        
        $guestCart->delete();
    }
}
