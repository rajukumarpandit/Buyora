<?php

namespace App\Infrastructure\Product\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    /**
     * Get products based on search, status, category, brand, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a product by ID.
     */
    public function findById(int $id): ?Product;

    /**
     * Create a new product.
     */
    public function create(array $data): Product;

    /**
     * Update an existing product.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a product.
     */
    public function delete(int $id): bool;

    /**
     * Get query builder instance for products (for Yajra DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get query builder instance for soft-deleted (trashed) products.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Restore a soft-deleted product.
     */
    public function restore(int $id): bool;

    /**
     * Permanently delete a product.
     */
    public function forceDelete(int $id): bool;

    /**
     * Bulk soft-delete products.
     */
    public function bulkDelete(array $ids): bool;

    /**
     * Bulk restore products.
     */
    public function bulkRestore(array $ids): bool;

    /**
     * Bulk permanently delete products.
     */
    public function bulkForceDelete(array $ids): bool;
}
