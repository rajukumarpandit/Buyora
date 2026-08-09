<?php

namespace App\Application\Product\Services;

use App\Application\Product\DTOs\ProductStoreDTO;
use App\Application\Product\DTOs\ProductUpdateDTO;
use App\Infrastructure\Product\Repositories\ProductRepositoryInterface;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Get list of products.
     */
    public function getProducts(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->productRepository->all($filters, $perPage);
    }

    /**
     * Get query builder instance for Yajra DataTables.
     */
    public function getDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->productRepository->getQueryBuilder();
    }

    /**
     * Find a product by ID.
     */
    public function findProductById(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Create a new product.
     */
    public function createProduct(ProductStoreDTO $dto): Product
    {
        Log::channel('product')->info('Creating product', [
            'user_id' => $dto->created_by,
            'name'    => $dto->name,
            'type'    => $dto->type,
            'sku'     => $dto->sku,
        ]);

        return DB::transaction(function () use ($dto) {
            $slug = Str::slug($dto->name) . '-' . Str::random(5);

            // Handle primary image upload
            $imagePath = null;
            if ($dto->image) {
                $imagePath = $dto->image->store('products', 'public');
            }

            // Handle gallery images uploads
            $galleryPaths = [];
            foreach ($dto->images as $file) {
                $galleryPaths[] = $file->store('products/gallery', 'public');
            }

            // Simple product stock configurations
            $qty = $dto->type === 'variable' ? 0 : $dto->quantity;
            $stockStatus = $dto->type === 'variable' ? 'in_stock' : $dto->stock_status;

            $product = $this->productRepository->create([
                'name' => $dto->name,
                'slug' => $slug,
                'sku' => $dto->sku,
                'type' => $dto->type,
                'description' => $dto->description,
                'short_description' => $dto->short_description,
                'price' => $dto->price,
                'compare_at_price' => $dto->compare_at_price,
                'cost_price' => $dto->cost_price,
                'quantity' => $qty,
                'low_stock_threshold' => $dto->low_stock_threshold,
                'stock_status' => $stockStatus,
                'track_quantity' => $dto->track_quantity,
                'category_id' => $dto->category_id,
                'brand_id' => $dto->brand_id,
                'tax_id' => $dto->tax_id,
                'commission_id' => $dto->commission_id,
                'status' => $dto->status,
                'is_featured' => $dto->is_featured,
                'image' => $imagePath,
                'images' => $galleryPaths,
                'created_by' => $dto->created_by,
            ]);

            if ($dto->type === 'simple') {
                // Record stock log for simple product
                if ($qty > 0) {
                    InventoryLog::create([
                        'product_id' => $product->id,
                        'product_variant_id' => null,
                        'type' => 'in',
                        'quantity' => $qty,
                        'balance' => $qty,
                        'note' => 'Initial stock seed',
                        'created_by' => $dto->created_by,
                    ]);
                }
            } else {
                // Variable product setup
                // 1. Link attributes
                if (!empty($dto->attribute_ids)) {
                    $product->attributes()->sync($dto->attribute_ids);
                }

                // 2. Add variations
                $totalQty = 0;
                foreach ($dto->variants as $varData) {
                    $variantQty = isset($varData['quantity']) ? (int)$varData['quantity'] : 0;
                    $totalQty += $variantQty;

                    $variant = ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $varData['sku'] ?? null,
                        'price' => isset($varData['price']) ? (float)$varData['price'] : 0.00,
                        'compare_at_price' => isset($varData['compare_at_price']) && $varData['compare_at_price'] !== '' ? (float)$varData['compare_at_price'] : null,
                        'quantity' => $variantQty,
                        'low_stock_threshold' => isset($varData['low_stock_threshold']) ? (int)$varData['low_stock_threshold'] : 2,
                        'stock_status' => $variantQty > 0 ? 'in_stock' : 'out_of_stock',
                        'attribute_values' => $varData['attribute_values'] ?? [],
                        'status' => 'active',
                    ]);

                    // Record Variant Stock Log
                    if ($variantQty > 0) {
                        InventoryLog::create([
                            'product_id' => $product->id,
                            'product_variant_id' => $variant->id,
                            'type' => 'in',
                            'quantity' => $variantQty,
                            'balance' => $variantQty,
                            'note' => 'Initial variant stock seed',
                            'created_by' => $dto->created_by,
                        ]);
                    }
                }

                // Update product aggregate quantity
                $product->update([
                    'quantity' => $totalQty,
                    'stock_status' => $totalQty > 0 ? 'in_stock' : 'out_of_stock'
                ]);
            }

            // Attach tags and related products
            if (!empty($dto->tag_ids)) {
                $product->tags()->sync($dto->tag_ids);
            }
            if (!empty($dto->related_product_ids)) {
                $product->relatedProducts()->sync($dto->related_product_ids);
            }

            return $product;
        });
    }

    /**
     * Update an existing product.
     */
    public function updateProduct(int $id, ProductUpdateDTO $dto): bool
    {
        Log::channel('product')->info('Updating product', [
            'user_id'   => $dto->created_by,
            'product_id'=> $id,
            'changes'   => $dto->toArray(),
        ]);

        return DB::transaction(function () use ($id, $dto) {
            $product = $this->productRepository->findById($id);
            if (!$product) {
                return false;
            }

            // Image updates
            $imagePath = $product->image;
            if ($dto->image) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $imagePath = $dto->image->store('products', 'public');
            }

            // Append gallery images if uploaded
            $galleryPaths = $product->images ?? [];
            foreach ($dto->images as $file) {
                $galleryPaths[] = $file->store('products/gallery', 'public');
            }

            $oldQty = $product->quantity;
            $newQty = $dto->type === 'variable' ? 0 : $dto->quantity;

            $this->productRepository->update($id, [
                'name' => $dto->name,
                'sku' => $dto->sku,
                'description' => $dto->description,
                'short_description' => $dto->short_description,
                'price' => $dto->price,
                'compare_at_price' => $dto->compare_at_price,
                'cost_price' => $dto->cost_price,
                'quantity' => $newQty,
                'low_stock_threshold' => $dto->low_stock_threshold,
                'stock_status' => $dto->type === 'variable' ? 'in_stock' : $dto->stock_status,
                'track_quantity' => $dto->track_quantity,
                'category_id' => $dto->category_id,
                'brand_id' => $dto->brand_id,
                'tax_id' => $dto->tax_id,
                'commission_id' => $dto->commission_id,
                'status' => $dto->status,
                'is_featured' => $dto->is_featured,
                'image' => $imagePath,
                'images' => $galleryPaths,
            ]);

            if ($dto->type === 'simple') {
                // Stock audit logs for simple product
                if ($newQty !== $oldQty) {
                    $diff = $newQty - $oldQty;
                    $logType = $diff > 0 ? 'in' : 'out';

                    InventoryLog::create([
                        'product_id' => $product->id,
                        'product_variant_id' => null,
                        'type' => 'adjustment',
                        'quantity' => $diff,
                        'balance' => $newQty,
                        'note' => 'Manual stock update',
                        'created_by' => $dto->created_by,
                    ]);
                }

                // Delete variants if it was variable previously
                $product->variants()->delete();
            } else {
                // Variable product setup
                // Sync attributes list
                $product->attributes()->sync($dto->attribute_ids);

                // Get existing variants IDs to track deletion
                $existingVariantIds = $product->variants->pluck('id')->toArray();
                $processedVariantIds = [];
                $totalQty = 0;

                foreach ($dto->variants as $varData) {
                    $variantId = $varData['id'] ?? null;
                    $variantQty = isset($varData['quantity']) ? (int)$varData['quantity'] : 0;
                    $totalQty += $variantQty;

                    if ($variantId && in_array($variantId, $existingVariantIds)) {
                        // Update existing variation
                        $variant = ProductVariant::find($variantId);
                        $oldVarQty = $variant->quantity;

                        $variant->update([
                            'sku' => $varData['sku'] ?? null,
                            'price' => isset($varData['price']) ? (float)$varData['price'] : 0.00,
                            'compare_at_price' => isset($varData['compare_at_price']) && $varData['compare_at_price'] !== '' ? (float)$varData['compare_at_price'] : null,
                            'quantity' => $variantQty,
                            'low_stock_threshold' => isset($varData['low_stock_threshold']) ? (int)$varData['low_stock_threshold'] : 2,
                            'stock_status' => $variantQty > 0 ? 'in_stock' : 'out_of_stock',
                            'attribute_values' => $varData['attribute_values'] ?? $variant->attribute_values,
                        ]);

                        if ($variantQty !== $oldVarQty) {
                            $diff = $variantQty - $oldVarQty;
                            InventoryLog::create([
                                'product_id' => $product->id,
                                'product_variant_id' => $variant->id,
                                'type' => 'adjustment',
                                'quantity' => $diff,
                                'balance' => $variantQty,
                                'note' => 'Manual variant stock adjustment',
                                'created_by' => $dto->created_by,
                            ]);
                        }
                        $processedVariantIds[] = $variantId;
                    } else {
                        // Create new variation
                        $variant = ProductVariant::create([
                            'product_id' => $product->id,
                            'sku' => $varData['sku'] ?? null,
                            'price' => isset($varData['price']) ? (float)$varData['price'] : 0.00,
                            'compare_at_price' => isset($varData['compare_at_price']) && $varData['compare_at_price'] !== '' ? (float)$varData['compare_at_price'] : null,
                            'quantity' => $variantQty,
                            'low_stock_threshold' => isset($varData['low_stock_threshold']) ? (int)$varData['low_stock_threshold'] : 2,
                            'stock_status' => $variantQty > 0 ? 'in_stock' : 'out_of_stock',
                            'attribute_values' => $varData['attribute_values'] ?? [],
                            'status' => 'active',
                        ]);

                        if ($variantQty > 0) {
                            InventoryLog::create([
                                'product_id' => $product->id,
                                'product_variant_id' => $variant->id,
                                'type' => 'in',
                                'quantity' => $variantQty,
                                'balance' => $variantQty,
                                'note' => 'Initial variant stock seed',
                                'created_by' => $dto->created_by,
                            ]);
                        }
                    }
                }

                // Delete removed variations
                $toDeleteIds = array_diff($existingVariantIds, $processedVariantIds);
                if (!empty($toDeleteIds)) {
                    ProductVariant::whereIn('id', $toDeleteIds)->delete();
                }

                // Update product aggregate quantity
                $product->update([
                    'quantity' => $totalQty,
                    'stock_status' => $totalQty > 0 ? 'in_stock' : 'out_of_stock'
                ]);
            }

            // Attach tags and related products
            if (isset($dto->tag_ids)) {
                $product->tags()->sync($dto->tag_ids);
            }
            if (isset($dto->related_product_ids)) {
                $product->relatedProducts()->sync($dto->related_product_ids);
            }

            return true;
        });
    }

    /**
     * Delete a product.
     */
    public function deleteProduct(int $id): bool
    {
        Log::channel('product')->info('Deleting product', [
            'user_id'    => auth()->id(),
            'product_id' => $id,
            'soft'       => true,
        ]);

        return $this->productRepository->delete($id);
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $product = $this->productRepository->findById($id);
        if (!$product) {
            return false;
        }

        $newStatus = $product->status === 'active' ? 'inactive' : 'active';
        
        Log::channel('product')->info('Toggling product status', [
            'user_id'    => auth()->id(),
            'product_id' => $id,
            'new_status' => $newStatus,
        ]);

        return $this->productRepository->update($id, ['status' => $newStatus]);
    }

    /**
     * Toggle featured state.
     */
    public function toggleFeatured(int $id): bool
    {
        $product = $this->productRepository->findById($id);
        if (!$product) {
            return false;
        }

        Log::channel('product')->info('Toggling product featured status', [
            'user_id'    => auth()->id(),
            'product_id' => $id,
            'is_featured'=> !$product->is_featured,
        ]);

        return $this->productRepository->update($id, ['is_featured' => !$product->is_featured]);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) products.
     */
    public function getTrashedDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->productRepository->getTrashedQueryBuilder();
    }

    /**
     * Restore a soft-deleted product.
     */
    public function restoreProduct(int $id): bool
    {
        return $this->productRepository->restore($id);
    }

    /**
     * Permanently delete a product.
     */
    public function forceDeleteProduct(int $id): bool
    {
        // Delete uploaded files
        $product = Product::withTrashed()->find($id);
        if ($product) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            if ($product->images) {
                foreach ($product->images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        Log::channel('product')->info('Deleting product', [
            'user_id'    => auth()->id(),
            'product_id' => $id,
            'soft'       => false,
        ]);

        return $this->productRepository->forceDelete($id);
    }

    /**
     * Perform bulk action.
     */
    public function bulkAction(string $action, array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        Log::channel('product')->info('Bulk product action', [
            'user_id' => auth()->id(),
            'action'  => $action,
            'ids'     => $ids,
        ]);

        return match ($action) {
            'delete' => $this->productRepository->bulkDelete($ids),
            'restore' => $this->productRepository->bulkRestore($ids),
            'force-delete' => $this->productRepository->bulkForceDelete($ids),
            default => false,
        };
    }
}
