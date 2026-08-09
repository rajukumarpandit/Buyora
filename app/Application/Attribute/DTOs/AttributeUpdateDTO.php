<?php

namespace App\Application\Attribute\DTOs;

class AttributeUpdateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $status = 'active',
        public readonly array $values = [],
        public readonly ?int $created_by = null
    ) {}

    /**
     * Create DTO from request array data.
     */
    public static function fromArray(array $data, ?int $createdBy = null): self
    {
        return new self(
            name: $data['name'],
            status: $data['status'] ?? 'active',
            values: $data['values'] ?? [],
            created_by: $createdBy
        );
    }
}
