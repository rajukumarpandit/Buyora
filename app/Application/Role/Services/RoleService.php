<?php

namespace App\Application\Role\Services;

use App\Application\Role\DTOs\RoleStoreDTO;
use App\Application\Role\DTOs\RoleUpdateDTO;
use App\Infrastructure\Role\Repositories\RoleRepositoryInterface;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class RoleService
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository
    ) {}

    /**
     * Get query builder instance for roles (for Yajra DataTables).
     */
    public function getRoleDataTableQuery(): Builder
    {
        return $this->roleRepository->getQueryBuilder();
    }

    /**
     * Get all roles.
     */
    public function getAllRoles(): Collection
    {
        return $this->roleRepository->all();
    }

    /**
     * Find a role by ID.
     */
    public function findRoleById(int $id): ?Role
    {
        return $this->roleRepository->findById($id);
    }

    /**
     * Create a new Spatie role.
     */
    public function createRole(RoleStoreDTO $dto): Role
    {
        $role = $this->roleRepository->create([
            'name' => $dto->name,
            'guard_name' => 'web'
        ]);

        // Sync Permissions
        $role->syncPermissions($dto->permissions);

        return $role;
    }

    /**
     * Update an existing Spatie role and sync permissions.
     */
    public function updateRole(int $id, RoleUpdateDTO $dto): bool
    {
        $role = $this->findRoleById($id);
        if (!$role) {
            return false;
        }

        $protectedRoles = ['super-admin', 'admin', 'vendor', 'customer'];
        $name = in_array($role->name, $protectedRoles) ? $role->name : $dto->name;

        $success = $this->roleRepository->update($id, [
            'name' => $name
        ]);

        if ($success) {
            $role->syncPermissions($dto->permissions);
        }

        return $success;
    }

    /**
     * Delete a Spatie role (core roles are protected).
     */
    public function deleteRole(int $id): bool
    {
        $role = $this->findRoleById($id);
        if (!$role) {
            return false;
        }

        // Protect core system roles from deletion
        $protectedRoles = ['super-admin', 'admin', 'vendor', 'customer'];
        if (in_array($role->name, $protectedRoles)) {
            return false;
        }

        return $this->roleRepository->delete($id);
    }

    /**
     * Get system permissions grouped by module.
     */
    public function getGroupedPermissions(): array
    {
        $permissions = $this->roleRepository->getAllPermissions();
        $grouped = [];

        foreach ($permissions as $permission) {
            $parts = explode('-', $permission->name);
            $moduleName = count($parts) > 1 ? ucfirst($parts[1]) : 'Dashboard';

            if ($permission->name === 'view-dashboard') {
                $moduleName = 'Dashboard';
            }

            $grouped[$moduleName][] = $permission;
        }

        return $grouped;
    }
}
