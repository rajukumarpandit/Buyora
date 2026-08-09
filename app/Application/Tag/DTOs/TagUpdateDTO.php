<?php

namespace App\Application\Tag\DTOs;

class TagUpdateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $slug = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            slug: $data['slug'] ?? null
        );
    }
}
