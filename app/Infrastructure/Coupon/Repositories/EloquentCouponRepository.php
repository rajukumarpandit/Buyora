<?php

namespace App\Infrastructure\Coupon\Repositories;

use App\Models\Coupon;

class EloquentCouponRepository implements CouponRepositoryInterface
{
    protected $model;

    public function __construct(Coupon $model)
    {
        $this->model = $model;
    }

    public function getBaseQuery()
    {
        return $this->model->query();
    }

    public function getTrashedQuery()
    {
        return $this->model->onlyTrashed();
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
        $coupon = $this->findById($id);
        if ($coupon) {
            $coupon->update($data);
        }
        return $coupon;
    }

    public function delete(int $id)
    {
        $coupon = $this->findById($id);
        return $coupon ? $coupon->delete() : false;
    }

    public function restore(int $id)
    {
        $coupon = $this->getTrashedQuery()->find($id);
        return $coupon ? $coupon->restore() : false;
    }

    public function forceDelete(int $id)
    {
        $coupon = $this->model->withTrashed()->find($id);
        return $coupon ? $coupon->forceDelete() : false;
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
        $coupon = $this->findById($id);
        if ($coupon) {
            $coupon->is_active = !$coupon->is_active;
            $coupon->save();
            return $coupon->is_active;
        }
        return false;
    }
}
