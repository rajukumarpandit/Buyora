<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Order::with('user')->orderBy('created_at', 'desc');

            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            return DataTables::of($query)
                ->addColumn('order_info', function ($row) {
                    return '<a href="' . route('orders.show', $row->id) . '" class="inline-flex items-center gap-2 font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors">' .
                           '<span class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center text-xs">#</span>' .
                           e($row->order_number) .
                           '</a>';
                })
                ->addColumn('customer', function ($row) {
                    $initial = substr($row->shipping_name, 0, 1);
                    return '<div class="flex items-center gap-3">' .
                           '<div class="w-9 h-9 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 dark:from-slate-700 dark:to-slate-800 flex items-center justify-center text-xs font-bold text-slate-600 dark:text-slate-300 shadow-inner">' . e($initial) . '</div>' .
                           '<div>' .
                           '<div class="font-bold text-slate-900 dark:text-white">' . e($row->shipping_name) . '</div>' .
                           '<div class="text-xs text-slate-500 dark:text-slate-400">' . e($row->shipping_email) . '</div>' .
                           '</div></div>';
                })
                ->addColumn('date', function ($row) {
                    return '<div class="font-medium text-slate-700 dark:text-slate-300">' . $row->created_at->format('M d, Y') . '</div>' .
                           '<div class="text-xs text-slate-500">' . $row->created_at->format('h:i A') . '</div>';
                })
                ->addColumn('total', function ($row) {
                    $paymentLabel = $row->payment_method === 'cod' ? 'COD' : 'Paid';
                    return '<div class="font-black text-slate-900 dark:text-white text-base">₹' . number_format($row->total) . '</div>' .
                           '<div class="text-[10px] uppercase font-bold text-slate-400">' . $paymentLabel . '</div>';
                })
                ->addColumn('status', function ($row) {
                    $statusConfig = [
                        'pending' => ['bg' => 'bg-amber-100 dark:bg-amber-500/10', 'text' => 'text-amber-700 dark:text-amber-400', 'dot' => 'bg-amber-500'],
                        'processing' => ['bg' => 'bg-blue-100 dark:bg-blue-500/10', 'text' => 'text-blue-700 dark:text-blue-400', 'dot' => 'bg-blue-500'],
                        'partially_shipped' => ['bg' => 'bg-indigo-100 dark:bg-indigo-500/10', 'text' => 'text-indigo-700 dark:text-indigo-400', 'dot' => 'bg-indigo-500'],
                        'shipped' => ['bg' => 'bg-purple-100 dark:bg-purple-500/10', 'text' => 'text-purple-700 dark:text-purple-400', 'dot' => 'bg-purple-500'],
                        'delivered' => ['bg' => 'bg-emerald-100 dark:bg-emerald-500/10', 'text' => 'text-emerald-700 dark:text-emerald-400', 'dot' => 'bg-emerald-500'],
                        'cancelled' => ['bg' => 'bg-red-100 dark:bg-red-500/10', 'text' => 'text-red-700 dark:text-red-400', 'dot' => 'bg-red-500'],
                    ];
                    $conf = $statusConfig[$row->status] ?? ['bg' => 'bg-slate-100 dark:bg-slate-800', 'text' => 'text-slate-700 dark:text-slate-300', 'dot' => 'bg-slate-500'];
                    return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider ' . $conf['bg'] . ' ' . $conf['text'] . '">' .
                           '<span class="w-1.5 h-1.5 rounded-full ' . $conf['dot'] . ' animate-pulse"></span>' .
                           str_replace('_', ' ', $row->status) .
                           '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<a href="' . route('orders.show', $row->id) . '" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-500/20 transition-all group-hover:scale-110">' .
                           '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>' .
                           '</a>';
                })
                ->rawColumns(['order_info', 'customer', 'date', 'total', 'status', 'action'])
                ->make(true);
        }

        return view('admin.orders.index');
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'user'])->findOrFail($id);
        
        return view('admin.orders.show', compact('order'));
    }

    public function invoice($id)
    {
        $order = Order::with(['items.product', 'user'])->findOrFail($id);
        
        return view('admin.orders.invoice', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'items' => 'required|array',
            'items.*' => 'exists:order_items,id',
            'status' => 'required|in:processed,shipped,delivered,cancelled',
            'tracking_number' => 'nullable|string|max:255'
        ]);

        $status = $request->status;
        $trackingNumber = $request->tracking_number;

        foreach ($request->items as $itemId) {
            $item = OrderItem::where('order_id', $order->id)->findOrFail($itemId);
            
            // Only update if status is different
            if ($item->status !== $status) {
                $item->status = $status;
                if ($status === 'shipped' && $trackingNumber) {
                    $item->tracking_number = $trackingNumber;
                }
                $item->save();
            }
        }

        // Update main order status
        $order->updateShipmentStatus();

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Selected items have been marked as ' . $status . '.');
    }
}
