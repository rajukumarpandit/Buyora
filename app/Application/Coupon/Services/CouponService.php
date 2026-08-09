<?php

namespace App\Application\Coupon\Services;

use App\Infrastructure\Coupon\Repositories\CouponRepositoryInterface;

class CouponService
{
    protected $repository;

    public function __construct(CouponRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getDataTableQuery()
    {
        return $this->repository->getBaseQuery();
    }

    public function getTrashedDataTableQuery()
    {
        return $this->repository->getTrashedQuery();
    }

    public function findCouponById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function createCoupon(\App\Application\Coupon\DTOs\CouponStoreDTO $dto)
    {
        $code = $dto->code ?: strtoupper(\Illuminate\Support\Str::random(8));

        $data = [
            'code' => $code,
            'description' => $dto->description,
            'type' => $dto->type,
            'value' => $dto->value,
            'min_spend' => $dto->min_spend,
            'max_spend' => $dto->max_spend,
            'usage_limit' => $dto->usage_limit,
            'usage_limit_per_user' => $dto->usage_limit_per_user,
            'start_date' => $dto->start_date,
            'end_date' => $dto->end_date,
            'is_active' => $dto->is_active,
        ];

        return $this->repository->create($data);
    }

    public function updateCoupon(int $id, \App\Application\Coupon\DTOs\CouponUpdateDTO $dto)
    {
        $coupon = $this->findCouponById($id);
        $code = $dto->code ?: $coupon->code; // Preserve old code if left empty

        $data = [
            'code' => $code,
            'description' => $dto->description,
            'type' => $dto->type,
            'value' => $dto->value,
            'min_spend' => $dto->min_spend,
            'max_spend' => $dto->max_spend,
            'usage_limit' => $dto->usage_limit,
            'usage_limit_per_user' => $dto->usage_limit_per_user,
            'start_date' => $dto->start_date,
            'end_date' => $dto->end_date,
            'is_active' => $dto->is_active,
        ];

        return $this->repository->update($id, $data);
    }

    public function deleteCoupon(int $id)
    {
        return $this->repository->delete($id);
    }

    public function restoreCoupon(int $id)
    {
        return $this->repository->restore($id);
    }

    public function forceDeleteCoupon(int $id)
    {
        return $this->repository->forceDelete($id);
    }

    public function toggleStatus(int $id)
    {
        return $this->repository->toggleStatus($id);
    }

    public function bulkAction(string $action, array $ids)
    {
        switch ($action) {
            case 'delete':
                return $this->repository->deleteMany($ids);
            case 'restore':
                return $this->repository->restoreMany($ids);
            case 'force-delete':
                return $this->repository->forceDeleteMany($ids);
        }
        return false;
    }
}
