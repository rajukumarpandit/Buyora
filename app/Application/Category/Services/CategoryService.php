<?php

namespace App\Application\Category\Services;

use App\Application\Category\DTOs\CategoryStoreDTO;
use App\Application\Category\DTOs\CategoryUpdateDTO;
use App\Infrastructure\Category\Repositories\CategoryRepositoryInterface;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryService
{
    public function __construct(
        protected CategoryRepositoryInterface $categoryRepository
    ) {}

    /**
     * Get list of categories.
     */
    public function getCategories(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->categoryRepository->all($filters, $perPage);
    }

    /**
     * Get query builder instance for Yajra DataTables.
     */
    public function getDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->categoryRepository->getQueryBuilder();
    }

    /**
     * Find a category by ID.
     */
    public function findCategoryById(int $id): ?Category
    {
        return $this->categoryRepository->findById($id);
    }

    /**
     * Create a new category.
     */
    public function createCategory(CategoryStoreDTO $dto): Category
    {
        $slug = $this->generateUniqueSlug($dto->name);
        $imagePath = null;

        if ($dto->image) {
            $imagePath = $dto->image->store('categories', 'public');
        }

        $data = [
            'name' => $dto->name,
            'slug' => $slug,
            'image' => $imagePath,
            'status' => $dto->status,
            'is_featured' => $dto->is_featured,
            'created_by' => $dto->created_by,
        ];

        return $this->categoryRepository->create($data);
    }

    /**
     * Update an existing category.
     */
    public function updateCategory(int $id, CategoryUpdateDTO $dto): bool
    {
        $category = $this->categoryRepository->findById($id);
        if (!$category) {
            return false;
        }

        $data = [
            'name' => $dto->name,
            'status' => $dto->status,
            'is_featured' => $dto->is_featured,
        ];

        if ($dto->name !== $category->name) {
            $data['slug'] = $this->generateUniqueSlug($dto->name, $id);
        }

        if ($dto->image) {
            // Delete old image if it exists on disk
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $dto->image->store('categories', 'public');
        }

        return $this->categoryRepository->update($id, $data);
    }

    /**
     * Delete a category.
     */
    public function deleteCategory(int $id): bool
    {
        return $this->categoryRepository->delete($id);
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $category = $this->categoryRepository->findById($id);
        if (!$category) {
            return false;
        }

        $newStatus = $category->status === 'active' ? 'inactive' : 'active';
        return $this->categoryRepository->update($id, ['status' => $newStatus]);
    }

    /**
     * Toggle featured status.
     */
    public function toggleFeatured(int $id): bool
    {
        $category = $this->categoryRepository->findById($id);
        if (!$category) {
            return false;
        }

        return $this->categoryRepository->update($id, ['is_featured' => !$category->is_featured]);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) categories.
     */
    public function getTrashedDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->categoryRepository->getTrashedQueryBuilder();
    }

    /**
     * Restore a soft-deleted category.
     */
    public function restoreCategory(int $id): bool
    {
        return $this->categoryRepository->restore($id);
    }

    /**
     * Permanently delete a category.
     */
    public function forceDeleteCategory(int $id): bool
    {
        return $this->categoryRepository->forceDelete($id);
    }

    /**
     * Perform a bulk action on a list of category IDs.
     */
    public function bulkAction(string $action, array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        return match ($action) {
            'delete' => $this->categoryRepository->bulkDelete($ids),
            'restore' => $this->categoryRepository->bulkRestore($ids),
            'force-delete' => $this->categoryRepository->bulkForceDelete($ids),
            default => false,
        };
    }

    /**
     * Helper to generate a unique slug.
     */
    protected function generateUniqueSlug(string $name, ?int $exceptId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while (true) {
            $query = Category::where('slug', $slug);
            if ($exceptId) {
                $query->where('id', '!=', $exceptId);
            }
            
            if (!$query->exists()) {
                break;
            }

            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}
