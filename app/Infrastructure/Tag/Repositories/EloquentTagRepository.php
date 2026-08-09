<?php

namespace App\Infrastructure\Tag\Repositories;

use App\Models\Tag;

class EloquentTagRepository implements TagRepositoryInterface
{
    protected $model;

    public function __construct(Tag $model)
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
        $tag = $this->findById($id);
        if ($tag) {
            $tag->update($data);
        }
        return $tag;
    }

    public function delete(int $id)
    {
        $tag = $this->findById($id);
        return $tag ? $tag->delete() : false;
    }

    public function restore(int $id)
    {
        $tag = $this->getTrashedQuery()->find($id);
        return $tag ? $tag->restore() : false;
    }

    public function forceDelete(int $id)
    {
        $tag = $this->model->withTrashed()->find($id);
        return $tag ? $tag->forceDelete() : false;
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
}
