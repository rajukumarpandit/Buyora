<?php

namespace App\Application\Tax\DTOs;

class TaxStoreDTO
{
    public function __construct(
        public readonly string $name,
        public readonly float $rate,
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
            status: $data['status'] ?? 'active',
            created_by: $createdBy
        );
    }
}
