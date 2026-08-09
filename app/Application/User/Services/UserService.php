<?php

namespace App\Application\User\Services;

use App\Application\User\DTOs\UserStoreDTO;
use App\Application\User\DTOs\UserUpdateDTO;
use App\Infrastructure\Auth\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    /**
     * Get active users query builder for Yajra DataTables.
     */
    public function getUserDataTableQuery(): Builder
    {
        return $this->userRepository->getQueryBuilder();
    }

    /**
     * Get soft-deleted users query builder for Yajra DataTables.
     */
    public function getTrashedUserDataTableQuery(): Builder
    {
        return $this->userRepository->getTrashedQueryBuilder();
    }

    /**
     * Find a user by ID.
     */
    public function findUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Create a new user account.
     */
    public function createUser(UserStoreDTO $dto): User
    {
        $data = [
            'name' => $dto->name,
            'username' => $dto->username,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'gender' => $dto->gender,
            'status' => $dto->status,
            'password' => bcrypt($dto->password), // Hash password
        ];

        // Process avatar if uploaded
        if ($dto->avatar) {
            $path = $dto->avatar->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $user = $this->userRepository->create($data);

        // Assign Spatie Role
        $user->syncRoles([$dto->role]);

        return $user;
    }

    /**
     * Update an existing user account.
     */
    public function updateUser(int $id, UserUpdateDTO $dto): bool
    {
        $user = $this->findUserById($id);
        if (!$user) {
            return false;
        }

        $data = [
            'name' => $dto->name,
            'username' => $dto->username,
            'email' => $dto->email,
            'phone' => $dto->phone,
            'gender' => $dto->gender,
            'status' => $dto->status,
        ];

        // Hash and update password if provided
        if ($dto->password) {
            $data['password'] = bcrypt($dto->password);
        }

        // Process avatar if uploaded
        if ($dto->avatar) {
            // Delete old avatar
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $dto->avatar->store('avatars', 'public');
            $data['avatar'] = $path;
        }

        $success = $this->userRepository->update($id, $data);

        if ($success) {
            $user->syncRoles([$dto->role]);
        }

        return $success;
    }

    /**
     * Soft-delete a user.
     */
    public function deleteUser(int $id): bool
    {
        return $this->userRepository->delete($id);
    }

    /**
     * Restore a soft-deleted user.
     */
    public function restoreUser(int $id): bool
    {
        return $this->userRepository->restore($id);
    }

    /**
     * Permanently delete a user account and clear avatar.
     */
    public function forceDeleteUser(int $id): bool
    {
        $user = User::withTrashed()->find($id);
        if ($user && $user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        return $this->userRepository->forceDelete($id);
    }

    /**
     * Toggle a user's status.
     */
    public function toggleStatus(int $id): bool
    {
        $user = $this->findUserById($id);
        if (!$user) {
            return false;
        }

        $newStatus = match ($user->status) {
            'active' => 'inactive',
            'inactive' => 'active',
            'blocked' => 'active',
            default => 'active'
        };

        return $this->userRepository->update($id, ['status' => $newStatus]);
    }

    /**
     * Perform bulk action.
     */
    public function bulkAction(string $action, array $ids): bool
    {
        if (empty($ids)) {
            return false;
        }

        return match ($action) {
            'delete' => $this->userRepository->bulkDelete($ids),
            'restore' => $this->userRepository->bulkRestore($ids),
            'force-delete' => $this->userRepository->bulkForceDelete($ids),
            default => false
        };
    }
}
