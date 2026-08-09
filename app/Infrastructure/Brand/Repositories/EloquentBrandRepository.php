<?php

namespace App\Infrastructure\Brand\Repositories;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentBrandRepository implements BrandRepositoryInterface
{
    /**
     * Get brands based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Brand::query()->with('creator');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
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
     * Find a brand by ID.
     */
    public function findById(int $id): ?Brand
    {
        return Brand::find($id);
    }

    /**
     * Create a new brand.
     */
    public function create(array $data): Brand
    {
        return Brand::create($data);
    }

    /**
     * Update an existing brand.
     */
    public function update(int $id, array $data): bool
    {
        $brand = $this->findById($id);
        if (!$brand) {
            return false;
        }
        return $brand->update($data);
    }

    /**
     * Delete a brand.
     */
    public function delete(int $id): bool
    {
        $brand = $this->findById($id);
        if (!$brand) {
            return false;
        }
        return $brand->delete();
    }

    /**
     * Get query builder instance for brands (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Brand::query()->with('creator');
    }

    /**
     * Get query builder instance for soft-deleted (trashed) brands.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Brand::onlyTrashed()->with('creator');
    }

    /**
     * Restore a soft-deleted brand.
     */
    public function restore(int $id): bool
    {
        $brand = Brand::onlyTrashed()->find($id);
        if (!$brand) {
            return false;
        }
        return $brand->restore();
    }

    /**
     * Permanently delete a brand.
     */
    public function forceDelete(int $id): bool
    {
        $brand = Brand::withTrashed()->find($id);
        if (!$brand) {
            return false;
        }
        return $brand->forceDelete();
    }

    /**
     * Bulk soft-delete brands.
     */
    public function bulkDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Brand::whereIn('id', $ids)->delete() > 0;
    }

    /**
     * Bulk restore brands.
     */
    public function bulkRestore(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Brand::onlyTrashed()->whereIn('id', $ids)->restore() > 0;
    }

    /**
     * Bulk permanently delete brands.
     */
    public function bulkForceDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Brand::withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
    }
}
