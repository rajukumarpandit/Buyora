<?php

namespace App\Infrastructure\Commission\Repositories;

use App\Models\Commission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CommissionRepositoryInterface
{
    /**
     * Get commissions based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a commission by ID.
     */
    public function findById(int $id): ?Commission;

    /**
     * Create a new commission.
     */
    public function create(array $data): Commission;

    /**
     * Update an existing commission.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a commission.
     */
    public function delete(int $id): bool;

    /**
     * Get query builder instance for commissions (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get query builder instance for soft-deleted (trashed) commissions.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Restore a soft-deleted commission.
     */
    public function restore(int $id): bool;

    /**
     * Permanently delete a commission.
     */
    public function forceDelete(int $id): bool;

    /**
     * Bulk soft-delete commissions.
     */
    public function bulkDelete(array $ids): bool;

    /**
     * Bulk restore commissions.
     */
    public function bulkRestore(array $ids): bool;

    /**
     * Bulk permanently delete commissions.
     */
    public function bulkForceDelete(array $ids): bool;
}
