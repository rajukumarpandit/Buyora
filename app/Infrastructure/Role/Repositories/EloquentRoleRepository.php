<?php

namespace App\Infrastructure\Role\Repositories;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

class EloquentRoleRepository implements RoleRepositoryInterface
{
    /**
     * Get all roles.
     */
    public function all(): Collection
    {
        return Role::all();
    }

    /**
     * Find role by ID.
     */
    public function findById(int $id): ?Role
    {
        return Role::find($id);
    }

    /**
     * Create a new role.
     */
    public function create(array $data): Role
    {
        return Role::create([
            'name' => $data['name'],
            'guard_name' => $data['guard_name'] ?? 'web'
        ]);
    }

    /**
     * Update an existing role.
     */
    public function update(int $id, array $data): bool
    {
        $role = $this->findById($id);
        if (!$role) {
            return false;
        }
        return $role->update([
            'name' => $data['name']
        ]);
    }

    /**
     * Delete a role.
     */
    public function delete(int $id): bool
    {
        $role = $this->findById($id);
        if (!$role) {
            return false;
        }
        return $role->delete();
    }

    /**
     * Get query builder instance for roles (for Yajra DataTables).
     */
    public function getQueryBuilder(): \Illuminate\Database\Eloquent\Builder
    {
        return Role::query()->with('permissions');
    }

    /**
     * Get list of all permissions in the system.
     */
    public function getAllPermissions(): Collection
    {
        return Permission::all();
    }
}
