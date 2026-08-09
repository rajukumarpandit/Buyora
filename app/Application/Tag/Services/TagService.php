<?php

namespace App\Application\Tag\Services;

use App\Infrastructure\Tag\Repositories\TagRepositoryInterface;

class TagService
{
    protected $repository;

    public function __construct(TagRepositoryInterface $repository)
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

    public function findTagById(int $id)
    {
        return $this->repository->findById($id);
    }

    public function createTag(\App\Application\Tag\DTOs\TagStoreDTO $dto)
    {
        $data = [
            'name' => $dto->name,
            'slug' => $dto->slug ?: \Illuminate\Support\Str::slug($dto->name),
        ];

        return $this->repository->create($data);
    }

    public function updateTag(int $id, \App\Application\Tag\DTOs\TagUpdateDTO $dto)
    {
        $data = [
            'name' => $dto->name,
            'slug' => $dto->slug ?: \Illuminate\Support\Str::slug($dto->name),
        ];

        return $this->repository->update($id, $data);
    }

    public function deleteTag(int $id)
    {
        return $this->repository->delete($id);
    }

    public function restoreTag(int $id)
    {
        return $this->repository->restore($id);
    }

    public function forceDeleteTag(int $id)
    {
        return $this->repository->forceDelete($id);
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
