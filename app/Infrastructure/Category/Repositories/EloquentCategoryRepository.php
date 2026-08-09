<?php

namespace App\Infrastructure\Category\Repositories;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentCategoryRepository implements CategoryRepositoryInterface
{
    /**
     * Get categories based on search, status, sorting, etc.
     */
    public function all(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Category::query()->with('creator');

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
     * Find a category by ID.
     */
    public function findById(int $id): ?Category
    {
        return Category::find($id);
    }

    /**
     * Create a new category.
     */
    public function create(array $data): Category
    {
        return Category::create($data);
    }

    /**
     * Update an existing category.
     */
    public function update(int $id, array $data): bool
    {
        $category = $this->findById($id);
        if (!$category) {
            return false;
        }
        return $category->update($data);
    }

    /**
     * Delete a category.
     */
    public function delete(int $id): bool
    {
        $category = $this->findById($id);
        if (!$category) {
            return false;
        }
        return $category->delete();
    }

    /**
     * Get query builder instance for categories (for DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Category::query()->with('creator');
    }

    /**
     * Get query builder instance for soft-deleted (trashed) categories.
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Category::onlyTrashed()->with('creator');
    }

    /**
     * Restore a soft-deleted category.
     */
    public function restore(int $id): bool
    {
        $category = Category::onlyTrashed()->find($id);
        if (!$category) {
            return false;
        }
        return $category->restore();
    }

    /**
     * Permanently delete a category.
     */
    public function forceDelete(int $id): bool
    {
        $category = Category::withTrashed()->find($id);
        if (!$category) {
            return false;
        }
        return $category->forceDelete();
    }

    /**
     * Bulk soft-delete categories.
     */
    public function bulkDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Category::whereIn('id', $ids)->delete() > 0;
    }

    /**
     * Bulk restore categories.
     */
    public function bulkRestore(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Category::onlyTrashed()->whereIn('id', $ids)->restore() > 0;
    }

    /**
     * Bulk permanently delete categories.
     */
    public function bulkForceDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return Category::withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
    }
}
