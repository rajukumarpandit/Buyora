<?php

namespace App\Infrastructure\Commission\Repositories;

use App\Models\Commission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentCommissionRepository implements CommissionRepositoryInterface
{
    /**
     * Get commissions based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Commission::query()->with('creator');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('rate', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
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
     * Find a commission by ID.
     */
    public function findById(int $id): ?Commission
    {
        return Commission::find($id);
    }

    /**
     * Create a new commission.
     */
    public function create(array $data): Commission
    {
        return Commission::create($data);
    }

    /**
     * Update an existing commission.
     */
    public function update(int $id, array $data): bool
    {
        $commission = $this->findById($id);
        if (!$commission) {
            return false;
        }
        return $commission->update($data);
    }

    /**
     * Delete a commission.
     */
    public function delete(int $id): bool
    {
        $commission = $this->findById($id);
        if (!$commission) {
            return false;
        }
        return $commission->delete();
    }

    /**
     * Get query builder instance for commissions (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Commission::query()->with('creator');
    }

    /**
     * Get query builder instance for soft-deleted (trashed) commissions.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Commission::onlyTrashed()->with('creator');
    }

    /**
     * Restore a soft-deleted commission.
     */
    public function restore(int $id): bool
    {
        $commission = Commission::onlyTrashed()->find($id);
        if (!$commission) {
            return false;
        }
        return $commission->restore();
    }

    /**
     * Permanently delete a commission.
     */
    public function forceDelete(int $id): bool
    {
        $commission = Commission::withTrashed()->find($id);
        if (!$commission) {
            return false;
        }
        return $commission->forceDelete();
    }

    /**
     * Bulk soft-delete commissions.
     */
    public function bulkDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Commission::whereIn('id', $ids)->delete() > 0;
    }

    /**
     * Bulk restore commissions.
     */
    public function bulkRestore(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Commission::onlyTrashed()->whereIn('id', $ids)->restore() > 0;
    }

    /**
     * Bulk permanently delete commissions.
     */
    public function bulkForceDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Commission::withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
    }
}
