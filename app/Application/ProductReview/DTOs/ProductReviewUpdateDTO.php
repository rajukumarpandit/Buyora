<?php

namespace App\Application\ProductReview\DTOs;

class ProductReviewUpdateDTO
{
    public function __construct(
        public readonly int $product_id,
        public readonly int $user_id,
        public readonly int $rating,
        public readonly ?string $comment,
        public readonly bool $is_approved
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            product_id: (int) $data['product_id'],
            user_id: (int) $data['user_id'],
            rating: (int) $data['rating'],
            comment: $data['comment'] ?? null,
            is_approved: isset($data['is_approved']) ? (bool) $data['is_approved'] : true
        );
    }
}
