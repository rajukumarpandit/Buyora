<?php

namespace App\Application\Tax\DTOs;

class TaxUpdateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly float $rate,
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
            status: $data['status'] ?? 'active'
        );
    }
}
