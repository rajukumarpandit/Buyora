<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Commission;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Tax;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@buyora.test')->first() ?? User::first();
        $adminId = $admin ? $admin->id : null;

        $electronics = Category::where('name', 'Electronics')->first() ?? Category::first();
        $apparel = Category::where('name', 'Apparel')->first() ?? Category::where('name', 'Clothing')->first();
        if (!$apparel) {
            $apparel = Category::first();
        }

        $apple = Brand::where('name', 'Apple')->first() ?? Brand::first();
        $nike = Brand::where('name', 'Nike')->first() ?? Brand::first();

        $gst = Tax::where('name', 'like', '%GST%')->first() ?? Tax::first();
        $vat = Tax::where('name', 'like', '%VAT%')->first() ?? Tax::first();

        $elecComm = Commission::where('name', 'like', '%Electronics%')->first() ?? Commission::first();
        $appComm = Commission::where('name', 'like', '%Apparel%')->first() ?? Commission::first();

        // 1. Seed Simple Product: iPhone 15 Pro
        if ($electronics && $apple) {
            $iphone = Product::firstOrCreate(
                ['slug' => 'iphone-15-pro'],
                [
                    'name' => 'iPhone 15 Pro',
                    'sku' => 'iph15pro-128',
                    'type' => 'simple',
                    'description' => '<p>The iPhone 15 Pro features a strong and lightweight aerospace-grade titanium design with textured matte-glass back. It also features a Ceramic Shield front cover that is tougher than any smartphone glass.</p>',
                    'short_description' => 'Titanium design, A17 Pro chip, powerful camera system.',
                    'price' => 999.00,
                    'compare_at_price' => 1099.00,
                    'cost_price' => 550.00,
                    'quantity' => 45,
                    'low_stock_threshold' => 5,
                    'stock_status' => 'in_stock',
                    'track_quantity' => true,
                    'category_id' => $electronics->id,
                    'brand_id' => $apple->id,
                    'tax_id' => $gst ? $gst->id : null,
                    'commission_id' => $elecComm ? $elecComm->id : null,
                    'status' => 'active',
                    'is_featured' => true,
                    'created_by' => $adminId,
                ]
            );

            // Audit Log
            InventoryLog::firstOrCreate(
                [
                    'product_id' => $iphone->id,
                    'type' => 'in',
                    'quantity' => 45,
                ],
                [
                    'balance' => 45,
                    'note' => 'Initial stock import',
                    'created_by' => $adminId,
                ]
            );
        }

        // 2. Seed Variable Product: Nike Air Max
        if ($apparel && $nike) {
            $airmax = Product::firstOrCreate(
                ['slug' => 'nike-air-max'],
                [
                    'name' => 'Nike Air Max 90',
                    'sku' => 'nike-am90',
                    'type' => 'variable',
                    'description' => '<p>Nothing as fly, nothing as comfortable, nothing as proven. The Nike Air Max 90 stays true to its OG running roots with the iconic Waffle sole, stitched overlays and classic TPU accents.</p>',
                    'short_description' => 'Classic running shoes with iconic Air cushion comfort.',
                    'price' => 130.00,
                    'compare_at_price' => 150.00,
                    'cost_price' => 70.00,
                    'quantity' => 0, // calculated from variants
                    'low_stock_threshold' => 5,
                    'stock_status' => 'in_stock',
                    'track_quantity' => true,
                    'category_id' => $apparel->id,
                    'brand_id' => $nike->id,
                    'tax_id' => $vat ? $vat->id : null,
                    'commission_id' => $appComm ? $appComm->id : null,
                    'status' => 'active',
                    'is_featured' => true,
                    'created_by' => $adminId,
                ]
            );

            // Link attributes "Color" and "Size"
            $colorAttr = Attribute::where('name', 'Color')->first();
            $sizeAttr = Attribute::where('name', 'Size')->first();

            if ($colorAttr && $sizeAttr) {
                $airmax->attributes()->syncWithoutDetaching([$colorAttr->id, $sizeAttr->id]);

                // Mock Variations details
                $variations = [
                    ['Color' => 'Red', 'Size' => 'M', 'qty' => 15, 'sku' => 'nike-am90-rd-m'],
                    ['Color' => 'Red', 'Size' => 'L', 'qty' => 20, 'sku' => 'nike-am90-rd-l'],
                    ['Color' => 'Blue', 'Size' => 'M', 'qty' => 10, 'sku' => 'nike-am90-bl-m'],
                    ['Color' => 'Blue', 'Size' => 'L', 'qty' => 5, 'sku' => 'nike-am90-bl-l']
                ];

                $totalQty = 0;

                foreach ($variations as $var) {
                    $variant = ProductVariant::firstOrCreate(
                        [
                            'product_id' => $airmax->id,
                            'sku' => $var['sku']
                        ],
                        [
                            'price' => 130.00,
                            'compare_at_price' => 150.00,
                            'quantity' => $var['qty'],
                            'low_stock_threshold' => 2,
                            'stock_status' => 'in_stock',
                            'attribute_values' => json_encode(['Color' => $var['Color'], 'Size' => $var['Size']]),
                            'status' => 'active',
                        ]
                    );

                    $totalQty += $var['qty'];

                    // Variant Stock Log
                    InventoryLog::firstOrCreate(
                        [
                            'product_id' => $airmax->id,
                            'product_variant_id' => $variant->id,
                            'type' => 'in',
                            'quantity' => $var['qty'],
                        ],
                        [
                            'balance' => $var['qty'],
                            'note' => 'Initial variant stock seed',
                            'created_by' => $adminId,
                        ]
                    );
                }

                // Update product aggregate quantity
                $airmax->update(['quantity' => $totalQty]);
            }
        }

        // 3. Generate 50 additional random products
        $categories = Category::all();
        $brands = Brand::all();
        $taxes = Tax::all();
        $commissions = Commission::all();
        $attributes = Attribute::all();

        $faker = \Faker\Factory::create();

        for ($i = 0; $i < 50; $i++) {
            $type = $faker->randomElement(['simple', 'variable']);
            
            $name = $faker->words(3, true) . ' ' . $faker->randomNumber(3);
            $slug = Str::slug($name) . '-' . Str::random(4);
            $price = $faker->randomFloat(2, 10, 500);
            $comparePrice = $faker->boolean(70) ? $price + $faker->randomFloat(2, 10, 100) : null;
            $quantity = $faker->numberBetween(0, 100);

            $product = Product::create([
                'name' => ucwords($name),
                'slug' => $slug,
                'sku' => strtoupper(Str::random(10)),
                'type' => $type,
                'description' => '<p>' . implode('</p><p>', $faker->paragraphs(2)) . '</p>',
                'short_description' => $faker->sentence(),
                'price' => $price,
                'compare_at_price' => $comparePrice,
                'cost_price' => $price * 0.6,
                'quantity' => $type === 'simple' ? $quantity : 0,
                'low_stock_threshold' => 5,
                'stock_status' => $quantity > 0 ? 'in_stock' : 'out_of_stock',
                'track_quantity' => true,
                'category_id' => $categories->count() > 0 ? $categories->random()->id : null,
                'brand_id' => $brands->count() > 0 ? $brands->random()->id : null,
                'tax_id' => $taxes->count() > 0 ? $taxes->random()->id : null,
                'commission_id' => $commissions->count() > 0 ? $commissions->random()->id : null,
                'status' => 'active',
                'is_featured' => $faker->boolean(20),
                'created_by' => $adminId,
            ]);

            if ($type === 'simple') {
                InventoryLog::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $quantity,
                    'balance' => $quantity,
                    'note' => 'Initial stock import',
                    'created_by' => $adminId,
                ]);
            } else {
                if ($attributes->count() > 0) {
                    $attr = $attributes->random();
                    $product->attributes()->syncWithoutDetaching([$attr->id]);
                    
                    $varCount = $faker->numberBetween(2, 5);
                    $totalQty = 0;
                    
                    for ($v = 0; $v < $varCount; $v++) {
                        $vQty = $faker->numberBetween(0, 50);
                        $variantPrice = $price + $faker->randomFloat(2, 0, 50);
                        
                        $variant = ProductVariant::create([
                            'product_id' => $product->id,
                            'sku' => $product->sku . '-' . $v,
                            'price' => $variantPrice,
                            'compare_at_price' => $comparePrice ? $variantPrice + 20 : null,
                            'quantity' => $vQty,
                            'low_stock_threshold' => 2,
                            'stock_status' => $vQty > 0 ? 'in_stock' : 'out_of_stock',
                            'attribute_values' => json_encode([$attr->name => 'Option ' . ($v + 1)]),
                            'status' => 'active',
                        ]);
                        
                        $totalQty += $vQty;
                        
                        InventoryLog::create([
                            'product_id' => $product->id,
                            'product_variant_id' => $variant->id,
                            'type' => 'in',
                            'quantity' => $vQty,
                            'balance' => $vQty,
                            'note' => 'Initial variant stock import',
                            'created_by' => $adminId,
                        ]);
                    }
                    
                    $product->update([
                        'quantity' => $totalQty,
                        'stock_status' => $totalQty > 0 ? 'in_stock' : 'out_of_stock'
                    ]);
                }
            }
        }
    }
}
