<?php

namespace App\Application\Role\DTOs;

class RoleUpdateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly array $permissions
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            permissions: $data['permissions'] ?? []
        );
    }
}
