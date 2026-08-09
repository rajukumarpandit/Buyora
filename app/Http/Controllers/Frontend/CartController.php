<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Application\Cart\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $totals = $this->cartService->getCartTotals();
        
        return view('frontend.cart.index', compact('cart', 'totals'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'variant_id' => 'nullable|exists:product_variants,id'
        ]);

        $result = $this->cartService->addItem(
            $request->product_id, 
            $request->quantity, 
            $request->variant_id
        );

        return redirect()->back()->with('success', $result['message']);
    }

    public function update(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|string',
            'quantity' => 'required|integer|min:0'
        ]);

        $this->cartService->updateItem($request->cart_item_id, $request->quantity);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|string'
        ]);

        $this->cartService->removeItem($request->cart_item_id);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
