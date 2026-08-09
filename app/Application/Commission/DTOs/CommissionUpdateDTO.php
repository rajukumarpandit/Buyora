<?php

namespace App\Application\Commission\DTOs;

class CommissionUpdateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly float $rate,
        public readonly string $type = 'percent',
        public readonly string $status = 'active'
    ) {}

    /**
     * Create DTO from request array data.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            rate: (float)$data['rate'],
            type: $data['type'] ?? 'percent',
            status: $data['status'] ?? 'active'
        );
    }
}
