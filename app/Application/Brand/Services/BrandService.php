<?php

namespace App\Application\Brand\Services;

use App\Application\Brand\DTOs\BrandStoreDTO;
use App\Application\Brand\DTOs\BrandUpdateDTO;
use App\Infrastructure\Brand\Repositories\BrandRepositoryInterface;
use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandService
{
    public function __construct(
        protected BrandRepositoryInterface $brandRepository
    ) {}

    /**
     * Get list of brands.
     */
    public function getBrands(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->brandRepository->all($filters, $perPage);
    }

    /**
     * Get query builder instance for Yajra DataTables.
     */
    public function getDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->brandRepository->getQueryBuilder();
    }

    /**
     * Find a brand by ID.
     */
    public function findBrandById(int $id): ?Brand
    {
        return $this->brandRepository->findById($id);
    }

    /**
     * Create a new brand.
     */
    public function createBrand(BrandStoreDTO $dto): Brand
    {
        $slug = $this->generateUniqueSlug($dto->name);
        $imagePath = null;

        if ($dto->image) {
            $imagePath = $dto->image->store('brands', 'public');
        }

        $data = [
            'name' => $dto->name,
            'slug' => $slug,
            'image' => $imagePath,
            'status' => $dto->status,
            'is_featured' => $dto->is_featured,
            'created_by' => $dto->created_by,
        ];

        return $this->brandRepository->create($data);
    }

    /**
     * Update an existing brand.
     */
    public function updateBrand(int $id, BrandUpdateDTO $dto): bool
    {
        $brand = $this->brandRepository->findById($id);
        if (!$brand) {
            return false;
        }

        $data = [
            'name' => $dto->name,
            'status' => $dto->status,
            'is_featured' => $dto->is_featured,
        ];

        if ($dto->name !== $brand->name) {
            $data['slug'] = $this->generateUniqueSlug($dto->name, $id);
        }

        if ($dto->image) {
            // Delete old image if it exists on disk
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }
            $data['image'] = $dto->image->store('brands', 'public');
        }

        return $this->brandRepository->update($id, $data);
    }

    /**
     * Delete a brand.
     */
    public function deleteBrand(int $id): bool
    {
        return $this->brandRepository->delete($id);
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $brand = $this->brandRepository->findById($id);
        if (!$brand) {
            return false;
        }

        $newStatus = $brand->status === 'active' ? 'inactive' : 'active';
        return $this->brandRepository->update($id, ['status' => $newStatus]);
    }

    /**
     * Toggle featured status.
     */
    public function toggleFeatured(int $id): bool
    {
        $brand = $this->brandRepository->findById($id);
        if (!$brand) {
            return false;
        }

        return $this->brandRepository->update($id, ['is_featured' => !$brand->is_featured]);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) brands.
     */
    public function getTrashedDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->brandRepository->getTrashedQueryBuilder();
    }

    /**
     * Restore a soft-deleted brand.
     */
    public function restoreBrand(int $id): bool
    {
        return $this->brandRepository->restore($id);
    }

    /**
     * Permanently delete a brand.
     */
    public function forceDeleteBrand(int $id): bool
    {
        return $this->brandRepository->forceDelete($id);
    }

    /**
     * Perform a bulk action on a list of brand IDs.
     */
    public function bulkAction(string $action, array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        return match ($action) {
            'delete' => $this->brandRepository->bulkDelete($ids),
            'restore' => $this->brandRepository->bulkRestore($ids),
            'force-delete' => $this->brandRepository->bulkForceDelete($ids),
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
            $query = Brand::where('slug', $slug);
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
