<?php

namespace App\Infrastructure\Category\Repositories;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CategoryRepositoryInterface
{
    /**
     * Get categories based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a category by ID.
     */
    public function findById(int $id): ?Category;

    /**
     * Create a new category.
     */
    public function create(array $data): Category;

    /**
     * Update an existing category.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a category.
     */
    public function delete(int $id): bool;

    /**
     * Get query builder instance for categories (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get query builder instance for soft-deleted (trashed) categories.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Restore a soft-deleted category.
     */
    public function restore(int $id): bool;

    /**
     * Permanently delete a category.
     */
    public function forceDelete(int $id): bool;

    /**
     * Bulk soft-delete categories.
     */
    public function bulkDelete(array $ids): bool;

    /**
     * Bulk restore categories.
     */
    public function bulkRestore(array $ids): bool;

    /**
     * Bulk permanently delete categories.
     */
    public function bulkForceDelete(array $ids): bool;
}
