<?php

namespace App\Application\Attribute\Services;

use App\Application\Attribute\DTOs\AttributeStoreDTO;
use App\Application\Attribute\DTOs\AttributeUpdateDTO;
use App\Infrastructure\Attribute\Repositories\AttributeRepositoryInterface;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AttributeService
{
    public function __construct(
        protected AttributeRepositoryInterface $attributeRepository
    ) {}

    /**
     * Get list of attributes.
     */
    public function getAttributes(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->attributeRepository->all($filters, $perPage);
    }

    /**
     * Get query builder instance for Yajra DataTables.
     */
    public function getDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->attributeRepository->getQueryBuilder();
    }

    /**
     * Find an attribute by ID.
     */
    public function findAttributeById(int $id): ?Attribute
    {
        return $this->attributeRepository->findById($id);
    }

    /**
     * Create a new attribute and its values.
     */
    public function createAttribute(AttributeStoreDTO $dto): Attribute
    {
        return DB::transaction(function () use ($dto) {
            $attribute = $this->attributeRepository->create([
                'name' => $dto->name,
                'status' => $dto->status,
                'created_by' => $dto->created_by,
            ]);

            foreach ($dto->values as $val) {
                AttributeValue::create([
                    'attribute_id' => $attribute->id,
                    'value' => trim($val),
                    'created_by' => $dto->created_by,
                ]);
            }

            return $attribute;
        });
    }

    /**
     * Update an existing attribute and sync its values.
     */
    public function updateAttribute(int $id, AttributeUpdateDTO $dto): bool
    {
        return DB::transaction(function () use ($id, $dto) {
            $updated = $this->attributeRepository->update($id, [
                'name' => $dto->name,
                'status' => $dto->status,
            ]);

            if (!$updated) {
                return false;
            }

            $attribute = $this->findAttributeById($id);
            if (!$attribute) {
                return false;
            }

            // Sync values: delete old ones not in the update payload, firstOrCreate new ones
            $cleanedValues = array_map('trim', $dto->values);
            $attribute->values()->whereNotIn('value', $cleanedValues)->delete();

            foreach ($cleanedValues as $val) {
                if (!empty($val)) {
                    AttributeValue::firstOrCreate(
                        [
                            'attribute_id' => $attribute->id,
                            'value' => $val,
                        ],
                        [
                            'created_by' => $dto->created_by,
                        ]
                    );
                }
            }

            return true;
        });
    }

    /**
     * Delete an attribute.
     */
    public function deleteAttribute(int $id): bool
    {
        return $this->attributeRepository->delete($id);
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $attribute = $this->attributeRepository->findById($id);
        if (!$attribute) {
            return false;
        }

        $newStatus = $attribute->status === 'active' ? 'inactive' : 'active';
        return $this->attributeRepository->update($id, ['status' => $newStatus]);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) attributes.
     */
    public function getTrashedDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->attributeRepository->getTrashedQueryBuilder();
    }

    /**
     * Restore a soft-deleted attribute.
     */
    public function restoreAttribute(int $id): bool
    {
        return $this->attributeRepository->restore($id);
    }

    /**
     * Permanently delete an attribute.
     */
    public function forceDeleteAttribute(int $id): bool
    {
        return $this->attributeRepository->forceDelete($id);
    }

    /**
     * Perform a bulk action on a list of attribute IDs.
     */
    public function bulkAction(string $action, array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        return match ($action) {
            'delete' => $this->attributeRepository->bulkDelete($ids),
            'restore' => $this->attributeRepository->bulkRestore($ids),
            'force-delete' => $this->attributeRepository->bulkForceDelete($ids),
            default => false,
        };
    }
}
