<?php

namespace App\Infrastructure\Auth\Repositories;

use App\Models\User;

class EloquentUserRepository implements UserRepositoryInterface
{
    /**
     * Find a user by their email address.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Find a user by their ID.
     */
    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Update a user.
     */
    public function update(int $id, array $data): bool
    {
        $user = $this->findById($id);
        if (!$user) {
            return false;
        }
        return $user->update($data);
    }

    /**
     * Delete (soft-delete) a user.
     */
    public function delete(int $id): bool
    {
        $user = $this->findById($id);
        if (!$user) {
            return false;
        }
        return $user->delete();
    }

    /**
     * Restore a soft-deleted user.
     */
    public function restore(int $id): bool
    {
        $user = User::onlyTrashed()->find($id);
        if (!$user) {
            return false;
        }
        return $user->restore();
    }

    /**
     * Permanently delete a user.
     */
    public function forceDelete(int $id): bool
    {
        $user = User::withTrashed()->find($id);
        if (!$user) {
            return false;
        }
        return $user->forceDelete();
    }

    /**
     * Get active users query builder (for Yajra DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return User::query();
    }

    /**
     * Get soft-deleted users query builder (for Yajra DataTables).
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return User::onlyTrashed();
    }

    /**
     * Bulk soft-delete users.
     */
    public function bulkDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        $ids = array_filter($ids, fn($id) => $id != auth()->id());
        if (empty($ids)) {
            return false;
        }
        return User::whereIn('id', $ids)->delete() > 0;
    }

    /**
     * Bulk restore users.
     */
    public function bulkRestore(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        return User::onlyTrashed()->whereIn('id', $ids)->restore() > 0;
    }

    /**
     * Bulk permanently delete users.
     */
    public function bulkForceDelete(array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }
        $ids = array_filter($ids, fn($id) => $id != auth()->id());
        if (empty($ids)) {
            return false;
        }
        return User::withTrashed()->whereIn('id', $ids)->forceDelete() > 0;
    }
}
