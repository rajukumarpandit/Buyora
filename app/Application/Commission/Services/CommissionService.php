<?php

namespace App\Application\Commission\Services;

use App\Application\Commission\DTOs\CommissionStoreDTO;
use App\Application\Commission\DTOs\CommissionUpdateDTO;
use App\Infrastructure\Commission\Repositories\CommissionRepositoryInterface;
use App\Models\Commission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CommissionService
{
    public function __construct(
        protected CommissionRepositoryInterface $commissionRepository
    ) {}

    /**
     * Get list of commissions.
     */
    public function getCommissions(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->commissionRepository->all($filters, $perPage);
    }

    /**
     * Get query builder instance for Yajra DataTables.
     */
    public function getDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->commissionRepository->getQueryBuilder();
    }

    /**
     * Find a commission by ID.
     */
    public function findCommissionById(int $id): ?Commission
    {
        return $this->commissionRepository->findById($id);
    }

    /**
     * Create a new commission profile.
     */
    public function createCommission(CommissionStoreDTO $dto): Commission
    {
        $data = [
            'name' => $dto->name,
            'rate' => $dto->rate,
            'type' => $dto->type,
            'status' => $dto->status,
            'created_by' => $dto->created_by,
        ];

        return $this->commissionRepository->create($data);
    }

    /**
     * Update an existing commission profile.
     */
    public function updateCommission(int $id, CommissionUpdateDTO $dto): bool
    {
        $data = [
            'name' => $dto->name,
            'rate' => $dto->rate,
            'type' => $dto->type,
            'status' => $dto->status,
        ];

        return $this->commissionRepository->update($id, $data);
    }

    /**
     * Delete a commission profile.
     */
    public function deleteCommission(int $id): bool
    {
        return $this->commissionRepository->delete($id);
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(int $id): bool
    {
        $commission = $this->commissionRepository->findById($id);
        if (!$commission) {
            return false;
        }

        $newStatus = $commission->status === 'active' ? 'inactive' : 'active';
        return $this->commissionRepository->update($id, ['status' => $newStatus]);
    }

    /**
     * Get query builder instance for soft-deleted (trashed) commissions.
     */
    public function getTrashedDataTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->commissionRepository->getTrashedQueryBuilder();
    }

    /**
     * Restore a soft-deleted commission profile.
     */
    public function restoreCommission(int $id): bool
    {
        return $this->commissionRepository->restore($id);
    }

    /**
     * Permanently delete a commission profile.
     */
    public function forceDeleteCommission(int $id): bool
    {
        return $this->commissionRepository->forceDelete($id);
    }

    /**
     * Perform a bulk action on a list of commission IDs.
     */
    public function bulkAction(string $action, array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        return match ($action) {
            'delete' => $this->commissionRepository->bulkDelete($ids),
            'restore' => $this->commissionRepository->bulkRestore($ids),
            'force-delete' => $this->commissionRepository->bulkForceDelete($ids),
            default => false,
        };
    }
}
