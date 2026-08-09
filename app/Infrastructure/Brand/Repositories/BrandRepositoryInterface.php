<?php

namespace App\Infrastructure\Brand\Repositories;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BrandRepositoryInterface
{
    /**
     * Get brands based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a brand by ID.
     */
    public function findById(int $id): ?Brand;

    /**
     * Create a new brand.
     */
    public function create(array $data): Brand;

    /**
     * Update an existing brand.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a brand.
     */
    public function delete(int $id): bool;

    /**
     * Get query builder instance for brands (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get query builder instance for soft-deleted (trashed) brands.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Restore a soft-deleted brand.
     */
    public function restore(int $id): bool;

    /**
     * Permanently delete a brand.
     */
    public function forceDelete(int $id): bool;

    /**
     * Bulk soft-delete brands.
     */
    public function bulkDelete(array $ids): bool;

    /**
     * Bulk restore brands.
     */
    public function bulkRestore(array $ids): bool;

    /**
     * Bulk permanently delete brands.
     */
    public function bulkForceDelete(array $ids): bool;
}
