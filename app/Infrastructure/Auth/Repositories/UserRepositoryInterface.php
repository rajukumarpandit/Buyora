<?php

namespace App\Infrastructure\Auth\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Find a user by their email address.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Find a user by their ID.
     */
    public function findById(int $id): ?User;

    /**
     * Create a new user.
     */
    public function create(array $data): User;

    /**
     * Update a user.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete (soft-delete) a user.
     */
    public function delete(int $id): bool;

    /**
     * Restore a soft-deleted user.
     */
    public function restore(int $id): bool;

    /**
     * Permanently delete a user.
     */
    public function forceDelete(int $id): bool;

    /**
     * Get active users query builder (for Yajra DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get soft-deleted users query builder (for Yajra DataTables).
     */
    public function getTrashedQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Bulk soft-delete users.
     */
    public function bulkDelete(array $ids): bool;

    /**
     * Bulk restore users.
     */
    public function bulkRestore(array $ids): bool;

    /**
     * Bulk permanently delete users.
     */
    public function bulkForceDelete(array $ids): bool;
}
