<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('frontend.user.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.product')->where('user_id', Auth::id())->findOrFail($id);
        
        return view('frontend.user.orders.show', compact('order'));
    }

    public function cancelOrder(Request $request, $id)
    {
        $order = Order::with('items')->where('user_id', Auth::id())->findOrFail($id);
        
        $cancellableItems = $order->items->where('status', 'pending');
        
        if ($cancellableItems->isEmpty()) {
            return redirect()->back()->with('error', 'This order cannot be cancelled as items are already shipped or cancelled.');
        }

        foreach ($cancellableItems as $item) {
            $item->update(['status' => 'cancelled']);
        }

        $order->updateShipmentStatus();

        return redirect()->route('user.orders.show', $order->id)->with('success', 'Order has been successfully cancelled.');
    }

    public function cancelItem(Request $request, $orderId, $itemId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);
        
        $item = $order->items()->where('id', $itemId)->firstOrFail();

        if ($item->status !== 'pending') {
            return redirect()->back()->with('error', 'This item cannot be cancelled.');
        }

        $item->update(['status' => 'cancelled']);

        $order->updateShipmentStatus();

        return redirect()->route('user.orders.show', $order->id)->with('success', 'Item has been successfully cancelled.');
    }
}
