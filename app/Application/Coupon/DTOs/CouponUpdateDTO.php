<?php

namespace App\Application\Coupon\DTOs;

class CouponUpdateDTO
{
    public function __construct(
        public readonly ?string $code,
        public readonly ?string $description,
        public readonly string $type,
        public readonly float $value,
        public readonly ?float $min_spend,
        public readonly ?float $max_spend,
        public readonly ?int $usage_limit,
        public readonly ?int $usage_limit_per_user,
        public readonly ?string $start_date,
        public readonly ?string $end_date,
        public readonly bool $is_active
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            code: $data['code'] ?? null,
            description: $data['description'] ?? null,
            type: $data['type'],
            value: (float) $data['value'],
            min_spend: isset($data['min_spend']) ? (float) $data['min_spend'] : null,
            max_spend: isset($data['max_spend']) ? (float) $data['max_spend'] : null,
            usage_limit: isset($data['usage_limit']) ? (int) $data['usage_limit'] : null,
            usage_limit_per_user: isset($data['usage_limit_per_user']) ? (int) $data['usage_limit_per_user'] : null,
            start_date: $data['start_date'] ?? null,
            end_date: $data['end_date'] ?? null,
            is_active: isset($data['is_active']) ? (bool) $data['is_active'] : true
        );
    }
}
