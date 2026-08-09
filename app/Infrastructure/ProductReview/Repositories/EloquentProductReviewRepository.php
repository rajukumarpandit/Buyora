<?php

namespace App\Infrastructure\ProductReview\Repositories;

use App\Models\ProductReview;

class EloquentProductReviewRepository implements ProductReviewRepositoryInterface
{
    protected $model;

    public function __construct(ProductReview $model)
    {
        $this->model = $model;
    }

    public function getBaseQuery()
    {
        return $this->model->with(['product', 'user']);
    }

    public function getTrashedQuery()
    {
        return $this->model->onlyTrashed()->with(['product', 'user']);
    }

    public function findById(int $id)
    {
        return $this->model->withTrashed()->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $review = $this->findById($id);
        if ($review) {
            $review->update($data);
        }
        return $review;
    }

    public function delete(int $id)
    {
        $review = $this->findById($id);
        return $review ? $review->delete() : false;
    }

    public function restore(int $id)
    {
        $review = $this->getTrashedQuery()->find($id);
        return $review ? $review->restore() : false;
    }

    public function forceDelete(int $id)
    {
        $review = $this->model->withTrashed()->find($id);
        return $review ? $review->forceDelete() : false;
    }

    public function deleteMany(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function restoreMany(array $ids)
    {
        return $this->getTrashedQuery()->whereIn('id', $ids)->restore();
    }

    public function forceDeleteMany(array $ids)
    {
        return $this->model->withTrashed()->whereIn('id', $ids)->forceDelete();
    }

    public function toggleStatus(int $id)
    {
        $review = $this->findById($id);
        if ($review) {
            $review->is_approved = !$review->is_approved;
            $review->save();
            return $review->is_approved;
        }
        return false;
    }
}
