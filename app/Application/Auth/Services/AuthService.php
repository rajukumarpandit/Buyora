<?php

namespace App\Application\Auth\Services;

use App\Application\Auth\DTOs\LoginDTO;
use App\Application\Auth\DTOs\RegisterDTO;
use App\Infrastructure\Auth\Repositories\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    /**
     * Handle user registration.
     */
    public function register(RegisterDTO $dto): User
    {
        $userData = $dto->toArray();
        $userData['password'] = Hash::make($dto->password);
        $userData['status'] = 'active';

        $user = $this->userRepository->create($userData);

        // Assign default customer role
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            $user->assignRole('customer');
        }

        // Log the user in
        Auth::login($user);

        return $user;
    }

    /**
     * Handle user authentication.
     */
    public function login(LoginDTO $dto): bool
    {
        $credentials = [
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        if (Auth::attempt($credentials, $dto->remember)) {
            $user = Auth::user();
            $user->update([
                'last_login_at' => now(),
            ]);
            activity()->causedBy($user)->log('logged_in');
            return true;
        }

        return false;
    }

    /**
     * Handle user logout.
     */
    public function logout(): void
    {
        if (Auth::check()) {
            activity()->causedBy(Auth::user())->log('logged_out');
        }
        Auth::logout();
        
        if (request()->hasSession()) {
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }
    }
}
