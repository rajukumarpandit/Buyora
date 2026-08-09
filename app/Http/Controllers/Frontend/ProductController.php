<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        // Load the product with its necessary relationships
        $product = Product::with([
            'category', 
            'brand', 
            'tags', 
            'variants',
            'relatedProducts',
            'reviews.user'
        ])->findOrFail($id);

        $availableAttributes = [];
        $variantsData = [];

        if ($product->type === 'variable' && $product->variants->isNotEmpty()) {
            foreach ($product->variants as $variant) {
                if ($variant->status !== 'active') continue;

                $attrValues = $variant->attribute_values ?? [];
                if (is_string($attrValues)) {
                    $attrValues = json_decode($attrValues, true) ?? [];
                }
                
                foreach ($attrValues as $key => $value) {
                    if (!isset($availableAttributes[$key])) {
                        $availableAttributes[$key] = [];
                    }
                    if (!in_array($value, $availableAttributes[$key])) {
                        $availableAttributes[$key][] = $value;
                    }
                }

                $variantsData[] = [
                    'id' => $variant->id,
                    'sku' => $variant->sku,
                    'price' => (float) $variant->price,
                    'compare_at_price' => $variant->compare_at_price ? (float) $variant->compare_at_price : null,
                    'quantity' => $variant->quantity,
                    'stock_status' => $variant->stock_status,
                    'image' => $variant->image ? asset('storage/' . $variant->image) : null,
                    'attributes' => $attrValues
                ];
            }
        }

        return view('frontend.product.show', compact('product', 'availableAttributes', 'variantsData'));
    }
}
