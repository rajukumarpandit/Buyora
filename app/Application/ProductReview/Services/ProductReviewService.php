<?php

namespace App\Application\ProductReview\Services;

use App\Infrastructure\ProductReview\Repositories\ProductReviewRepositoryInterface;

class ProductReviewService
{
    protected $repository;

    public function __construct(ProductReviewRepositoryInterface $repository)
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

    public function findReviewById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function createReview(\App\Application\ProductReview\DTOs\ProductReviewStoreDTO $dto)
    {
        $data = [
            'product_id' => $dto->product_id,
            'user_id' => $dto->user_id,
            'rating' => $dto->rating,
            'comment' => $dto->comment,
            'is_approved' => $dto->is_approved,
        ];

        return $this->repository->create($data);
    }

    public function updateReview(int $id, \App\Application\ProductReview\DTOs\ProductReviewUpdateDTO $dto)
    {
        $data = [
            'product_id' => $dto->product_id,
            'user_id' => $dto->user_id,
            'rating' => $dto->rating,
            'comment' => $dto->comment,
            'is_approved' => $dto->is_approved,
        ];

        return $this->repository->update($id, $data);
    }

    public function deleteReview(int $id)
    {
        return $this->repository->delete($id);
    }

    public function restoreReview(int $id)
    {
        return $this->repository->restore($id);
    }

    public function forceDeleteReview(int $id)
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
