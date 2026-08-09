<?php

namespace App\Application\User\DTOs;

class UserUpdateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $username,
        public readonly string $email,
        public readonly string $phone,
        public readonly ?string $gender,
        public readonly string $status,
        public readonly ?string $password,
        public readonly ?\Illuminate\Http\UploadedFile $avatar,
        public readonly string $role
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            username: $data['username'],
            email: $data['email'],
            phone: $data['phone'],
            gender: $data['gender'] ?? null,
            status: $data['status'] ?? 'active',
            password: $data['password'] ?? null,
            avatar: $data['avatar'] ?? null,
            role: $data['role']
        );
    }
}
