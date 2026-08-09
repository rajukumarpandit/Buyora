<?php

namespace App\Application\Commission\DTOs;

class CommissionStoreDTO
{
    public function __construct(
        public readonly string $name,
        public readonly float $rate,
        public readonly string $type = 'percent',
        public readonly string $status = 'active',
        public readonly ?int $created_by = null
    ) {}

    /**
     * Create DTO from request array data.
     */
    public static function fromArray(array $data, ?int $createdBy = null): self
    {
        return new self(
            name: $data['name'],
            rate: (float)$data['rate'],
            type: $data['type'] ?? 'percent',
            status: $data['status'] ?? 'active',
            created_by: $createdBy
        );
    }
}
