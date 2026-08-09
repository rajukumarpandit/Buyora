<?php

namespace App\Application\Tax\Services;

use App\Application\Tax\DTOs\TaxStoreDTO;
use App\Application\Tax\DTOs\TaxUpdateDTO;
use App\Infrastructure\Tax\Repositories\TaxRepositoryInterface;
use App\Models\Tax;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaxService
{
    public function __construct(
        protected TaxRepositoryInterface $taxRepository
    ) {}

    /**
     * Get list of taxes.
     */
    public function getTaxes(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->taxRepository->all($filters, $perPage);
    }

    /**
     * Get query builder instance for Yajra DataTables.
     */
    public function getDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->taxRepository->getQueryBuilder();
    }

    /**
     * Find a tax by ID.
     */
    public function findTaxById(int $id): ?Tax
    {
        return $this->taxRepository->findById($id);
    }

    /**
     * Create a new tax rate.
     */
    public function createTax(TaxStoreDTO $dto): Tax
    {
        $data = [
            'name' => $dto->name,
            'rate' => $dto->rate,
            'status' => $dto->status,
            'created_by' => $dto->created_by,
        ];

        return $this->taxRepository->create($data);
    }

    /**
     * Update an existing tax rate.
     */
    public function updateTax(int $id, TaxUpdateDTO $dto): bool
    {
        $data = [
            'name' => $dto->name,
            'rate' => $dto->rate,
            'status' => $dto->status,
        ];

        return $this->taxRepository->update($id, $data);
    }

    /**
     * Delete a tax rate.
     */
    public function deleteTax(int $id): bool
    {
        return $this->taxRepository->delete($id);
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $tax = $this->taxRepository->findById($id);
        if (!$tax) {
            return false;
        }

        $newStatus = $tax->status === 'active' ? 'inactive' : 'active';
        return $this->taxRepository->update($id, ['status' => $newStatus]);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) taxes.
     */
    public function getTrashedDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->taxRepository->getTrashedQueryBuilder();
    }

    /**
     * Restore a soft-deleted tax rate.
     */
    public function restoreTax(int $id): bool
    {
        return $this->taxRepository->restore($id);
    }

    /**
     * Permanently delete a tax rate.
     */
    public function forceDeleteTax(int $id): bool
    {
        return $this->taxRepository->forceDelete($id);
    }

    /**
     * Perform a bulk action on a list of tax IDs.
     */
    public function bulkAction(string $action, array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        return match ($action) {
            'delete' => $this->taxRepository->bulkDelete($ids),
            'restore' => $this->taxRepository->bulkRestore($ids),
            'force-delete' => $this->taxRepository->bulkForceDelete($ids),
            default => false,
        };
    }
}
