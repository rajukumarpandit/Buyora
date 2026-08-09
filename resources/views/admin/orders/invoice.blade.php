<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - #{{ $order->order_number }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Tailwind CSS (via CDN for simplicity on standalone print view) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #f1f5f9; /* slate-100 */
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @media print {
            body {
                background-color: white;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body class="antialiased text-slate-800">

    <!-- Action Bar (Not printed) -->
    <div class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between no-print sticky top-0 z-50 shadow-sm">
        <div class="flex items-center gap-4">
            <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 border border-slate-200 rounded-lg text-sm font-medium hover:bg-slate-50 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back to Order
            </a>
            <h1 class="text-lg font-bold">Invoice #{{ $order->order_number }}</h1>
        </div>
        <div class="flex gap-3">
            <!-- The 'Download' action is best handled by browser's PDF print in modern setups unless dompdf is explicitly needed -->
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print / Download PDF
            </button>
        </div>
    </div>

    <!-- Invoice Document -->
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 my-8 shadow-sm border border-slate-200 print:shadow-none print:border-none print:m-0 print:p-0">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start gap-6 border-b border-slate-200 pb-8 mb-8">
            <div>
                <!-- Company Logo placeholder -->
                <div class="text-3xl font-black text-indigo-600 tracking-tight mb-2 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    Emoce
                </div>
                <p class="text-sm text-slate-500 font-medium">123 Commerce Street</p>
                <p class="text-sm text-slate-500 font-medium">New York, NY 10001</p>
                <p class="text-sm text-slate-500 font-medium">support@emoce.com</p>
            </div>
            <div class="text-left sm:text-right">
                <h2 class="text-4xl font-black text-slate-200 uppercase tracking-widest mb-2">Invoice</h2>
                <p class="text-sm font-bold text-slate-800">Invoice No: <span class="text-slate-500 font-medium">#{{ $order->order_number }}</span></p>
                <p class="text-sm font-bold text-slate-800 mt-1">Date: <span class="text-slate-500 font-medium">{{ $order->created_at->format('M d, Y') }}</span></p>
                @if($order->payment_status === 'paid')
                    <div class="inline-flex items-center gap-1.5 mt-3 px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded text-xs font-bold uppercase tracking-wider border border-emerald-100">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Paid
                    </div>
                @else
                    <div class="inline-flex items-center gap-1.5 mt-3 px-2.5 py-1 bg-amber-50 text-amber-600 rounded text-xs font-bold uppercase tracking-wider border border-amber-100">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Unpaid
                    </div>
                @endif
            </div>
        </div>

        <!-- Billing Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-10">
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Billed To</h3>
                <p class="font-bold text-slate-900 text-base mb-1">{{ $order->shipping_name }}</p>
                <p class="text-sm text-slate-600 mb-1">{{ $order->shipping_address }}</p>
                <p class="text-sm text-slate-600 mb-1">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                <p class="text-sm text-slate-600">{{ $order->shipping_country }}</p>
                <div class="mt-3 text-sm text-slate-600">
                    <p><span class="font-semibold text-slate-800">Email:</span> {{ $order->shipping_email }}</p>
                    <p><span class="font-semibold text-slate-800">Phone:</span> {{ $order->shipping_phone }}</p>
                </div>
            </div>
            <div class="sm:text-right">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Payment Details</h3>
                <p class="text-sm font-semibold text-slate-800 mb-1">Method: <span class="font-normal text-slate-600">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'Credit Card' }}</span></p>
                <p class="text-sm font-semibold text-slate-800 mb-1">Status: <span class="font-normal text-slate-600">{{ ucfirst($order->status) }}</span></p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="mb-10">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-200">
                        <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Item Details</th>
                        <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right w-32">Price</th>
                        <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center w-24">Qty</th>
                        <th class="py-3 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right w-32">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded bg-slate-50 border border-slate-100 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-4 h-4 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $item->product_name }}</p>
                                        @if($item->variant_name)
                                            <p class="text-xs text-slate-500 mt-0.5">{{ $item->variant_name }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 text-right font-medium text-slate-600">₹{{ number_format($item->price) }}</td>
                            <td class="py-4 px-4 text-center font-semibold text-slate-800">{{ $item->quantity }}</td>
                            <td class="py-4 px-4 text-right font-bold text-slate-800">₹{{ number_format($item->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="flex justify-end mb-12">
            <div class="w-full sm:w-1/2 md:w-1/3">
                <div class="flex justify-between items-center py-2 border-b border-slate-100 text-sm font-medium text-slate-600">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($order->subtotal) }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100 text-sm font-medium text-slate-600">
                    <span>Shipping</span>
                    <span>₹{{ number_format($order->shipping) }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-200 text-sm font-medium text-slate-600 mb-2">
                    <span>Tax</span>
                    <span>₹{{ number_format($order->tax) }}</span>
                </div>
                <div class="flex justify-between items-center py-3">
                    <span class="font-bold text-slate-800 text-base">Grand Total</span>
                    <span class="font-black text-indigo-600 text-xl">₹{{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="border-t border-slate-200 pt-8 mt-8 text-center sm:text-left text-sm text-slate-500">
            <p class="font-bold text-slate-700 mb-1">Thank you for your business!</p>
            <p>If you have any questions concerning this invoice, use the following contact information:</p>
            <p class="mt-2 text-indigo-600 font-medium">support@emoce.com | +1 (800) 123-4567</p>
        </div>

    </div>

</body>
</html>
