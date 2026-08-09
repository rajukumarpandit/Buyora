<?php

namespace App\Infrastructure\Coupon\Repositories;

interface CouponRepositoryInterface
{
    public function getBaseQuery();
    public function getTrashedQuery();
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function restore(int $id);
    public function forceDelete(int $id);
    public function deleteMany(array $ids);
    public function restoreMany(array $ids);
    public function forceDeleteMany(array $ids);
    public function toggleStatus(int $id);
}
