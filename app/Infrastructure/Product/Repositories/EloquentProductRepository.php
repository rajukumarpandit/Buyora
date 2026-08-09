<?php

namespace App\Infrastructure\Product\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentProductRepository implements ProductRepositoryInterface
{
    /**
     * Get products based on search, status, category, brand, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Product::query()->with(['category', 'brand', 'tax', 'commission', 'creator']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $query->orderBy('id', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find a product by ID.
     */
    public function findById(int $id): ?Product
    {
        return Product::with(['category', 'brand', 'tax', 'commission', 'attributes', 'variants', 'inventoryLogs.creator', 'inventoryLogs.variant'])->find($id);
    }

    /**
     * Create a new product.
     */
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Update an existing product.
     */
    public function update(int $id, array $data): bool
    {
        $product = Product::find($id);
        if (!$product) {
            return false;
        }
        return $product->update($data);
    }

    /**
     * Delete a product.
     */
    public function delete(int $id): bool
    {
        $product = Product::find($id);
        if (!$product) {
            return false;
        }
        return $product->delete();
    }

    /**
     * Get query builder instance for products (for Yajra DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Product::query()->with(['category', 'brand', 'tax', 'commission', 'creator']);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) products.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Product::onlyTrashed()->with(['category', 'brand', 'tax', 'commission', 'creator']);
    }

    /**
     * Restore a soft-deleted product.
     */
    public function restore(int $id): bool
    {
        $product = Product::onlyTrashed()->find($id);
        if (!$product) {
            return false;
        }
        return $product->restore();
    }

    /**
     * Permanently delete a product.
     */
    public function forceDelete(int $id): bool
    {
        $product = Product::withTrashed()->find($id);
        if (!$product) {
            return false;
        }
        return $product->forceDelete();
    }

    /**
     * Bulk soft-delete products.
     */
    public function bulkDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Product::whereIn('id', $ids)->delete() > 0;
    }

    /**
     * Bulk restore products.
     */
    public function bulkRestore(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Product::onlyTrashed()->whereIn('id', $ids)->restore() > 0;
    }

    /**
     * Bulk permanently delete products.
     */
    public function bulkForceDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Product::withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
    }
}
