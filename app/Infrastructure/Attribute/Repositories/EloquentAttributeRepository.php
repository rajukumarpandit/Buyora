<?php

namespace App\Infrastructure\Attribute\Repositories;

use App\Models\Attribute;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentAttributeRepository implements AttributeRepositoryInterface
{
    /**
     * Get attributes based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Attribute::query()->with(['creator', 'values']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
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
     * Find an attribute by ID.
     */
    public function findById(int $id): ?Attribute
    {
        return Attribute::with('values')->find($id);
    }

    /**
     * Create a new attribute.
     */
    public function create(array $data): Attribute
    {
        return Attribute::create($data);
    }

    /**
     * Update an existing attribute.
     */
    public function update(int $id, array $data): bool
    {
        $attribute = $this->findById($id);
        if (!$attribute) {
            return false;
        }
        return $attribute->update($data);
    }

    /**
     * Delete an attribute.
     */
    public function delete(int $id): bool
    {
        $attribute = $this->findById($id);
        if (!$attribute) {
            return false;
        }
        return $attribute->delete();
    }

    /**
     * Get query builder instance for attributes (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Attribute::query()->with(['creator', 'values']);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) attributes.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Attribute::onlyTrashed()->with(['creator', 'values']);
    }

    /**
     * Restore a soft-deleted attribute.
     */
    public function restore(int $id): bool
    {
        $attribute = Attribute::onlyTrashed()->find($id);
        if (!$attribute) {
            return false;
        }
        return $attribute->restore();
    }

    /**
     * Permanently delete an attribute.
     */
    public function forceDelete(int $id): bool
    {
        $attribute = Attribute::withTrashed()->find($id);
        if (!$attribute) {
            return false;
        }
        return $attribute->forceDelete();
    }

    /**
     * Bulk soft-delete attributes.
     */
    public function bulkDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Attribute::whereIn('id', $ids)->delete() > 0;
    }

    /**
     * Bulk restore attributes.
     */
    public function bulkRestore(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Attribute::onlyTrashed()->whereIn('id', $ids)->restore() > 0;
    }

    /**
     * Bulk permanently delete attributes.
     */
    public function bulkForceDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Attribute::withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
    }
}
