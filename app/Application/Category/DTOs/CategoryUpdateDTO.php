<?php

namespace App\Application\Category\DTOs;

use Illuminate\Http\UploadedFile;

class CategoryUpdateDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $status = 'active',
        public readonly bool $is_featured = false,
        public readonly ?UploadedFile $image = null
    ) {}

    /**
     * Create DTO from request array data.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            status: $data['status'] ?? 'active',
            is_featured: isset($data['is_featured']) ? (bool)$data['is_featured'] : false,
            image: $data['image'] ?? null
        );
    }
}
