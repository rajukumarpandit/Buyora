<?php

namespace App\Infrastructure\Attribute\Repositories;

use App\Models\Attribute;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface AttributeRepositoryInterface
{
    /**
     * Get attributes based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Find an attribute by ID.
     */
    public function findById(int $id): ?Attribute;

    /**
     * Create a new attribute.
     */
    public function create(array $data): Attribute;

    /**
     * Update an existing attribute.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete an attribute.
     */
    public function delete(int $id): bool;

    /**
     * Get query builder instance for attributes (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get query builder instance for soft-deleted (trashed) attributes.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Restore a soft-deleted attribute.
     */
    public function restore(int $id): bool;

    /**
     * Permanently delete an attribute.
     */
    public function forceDelete(int $id): bool;

    /**
     * Bulk soft-delete attributes.
     */
    public function bulkDelete(array $ids): bool;

    /**
     * Bulk restore attributes.
     */
    public function bulkRestore(array $ids): bool;

    /**
     * Bulk permanently delete attributes.
     */
    public function bulkForceDelete(array $ids): bool;
}
