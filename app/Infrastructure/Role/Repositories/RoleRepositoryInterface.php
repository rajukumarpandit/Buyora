<?php

namespace App\Infrastructure\Role\Repositories;

use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Collection;

interface RoleRepositoryInterface
{
    /**
     * Get all roles.
     */
    public function all(): Collection;

    /**
     * Find role by ID.
     */
    public function findById(int $id): ?Role;

    /**
     * Create a new role.
     */
    public function create(array $data): Role;

    /**
     * Update an existing role.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a role.
     */
    public function delete(int $id): bool;

    /**
     * Get query builder instance for roles (for Yajra DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get list of all permissions in the system.
     */
    public function getAllPermissions(): Collection;
}
