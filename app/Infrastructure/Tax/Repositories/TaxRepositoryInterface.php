<?php

namespace App\Infrastructure\Tax\Repositories;

use App\Models\Tax;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TaxRepositoryInterface
{
    /**
     * Get taxes based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a tax by ID.
     */
    public function findById(int $id): ?Tax;

    /**
     * Create a new tax.
     */
    public function create(array $data): Tax;

    /**
     * Update an existing tax.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a tax.
     */
    public function delete(int $id): bool;

    /**
     * Get query builder instance for taxes (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get query builder instance for soft-deleted (trashed) taxes.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Restore a soft-deleted tax.
     */
    public function restore(int $id): bool;

    /**
     * Permanently delete a tax.
     */
    public function forceDelete(int $id): bool;

    /**
     * Bulk soft-delete taxes.
     */
    public function bulkDelete(array $ids): bool;

    /**
     * Bulk restore taxes.
     */
    public function bulkRestore(array $ids): bool;

    /**
     * Bulk permanently delete taxes.
     */
    public function bulkForceDelete(array $ids): bool;
}
