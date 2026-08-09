<?php

namespace App\Infrastructure\Tax\Repositories;

use App\Models\Tax;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentTaxRepository implements TaxRepositoryInterface
{
    /**
     * Get taxes based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Tax::query()->with('creator');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('rate', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Default to order by id descending
        $query->orderBy('id', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Find a tax by ID.
     */
    public function findById(int $id): ?Tax
    {
        return Tax::find($id);
    }

    /**
     * Create a new tax.
     */
    public function create(array $data): Tax
    {
        return Tax::create($data);
    }

    /**
     * Update an existing tax.
     */
    public function update(int $id, array $data): bool
    {
        $tax = $this->findById($id);
        if (!$tax) {
            return false;
        }
        return $tax->update($data);
    }

    /**
     * Delete a tax.
     */
    public function delete(int $id): bool
    {
        $tax = $this->findById($id);
        if (!$tax) {
            return false;
        }
        return $tax->delete();
    }

    /**
     * Get query builder instance for taxes (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Tax::query()->with('creator');
    }

    /**
     * Get query builder instance for soft-deleted (trashed) taxes.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Tax::onlyTrashed()->with('creator');
    }

    /**
     * Restore a soft-deleted tax.
     */
    public function restore(int $id): bool
    {
        $tax = Tax::onlyTrashed()->find($id);
        if (!$tax) {
            return false;
        }
        return $tax->restore();
    }

    /**
     * Permanently delete a tax.
     */
    public function forceDelete(int $id): bool
    {
        $tax = Tax::withTrashed()->find($id);
        if (!$tax) {
            return false;
        }
        return $tax->forceDelete();
    }

    /**
     * Bulk soft-delete taxes.
     */
    public function bulkDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Tax::whereIn('id', $ids)->delete() > 0;
    }

    /**
     * Bulk restore taxes.
     */
    public function bulkRestore(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Tax::onlyTrashed()->whereIn('id', $ids)->restore() > 0;
    }

    /**
     * Bulk permanently delete taxes.
     */
    public function bulkForceDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Tax::withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
    }
}
