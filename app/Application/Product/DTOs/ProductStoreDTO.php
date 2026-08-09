<?php

namespace App\Application\Product\DTOs;

use Illuminate\Http\UploadedFile;

class ProductStoreDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $type, // simple, variable
        public readonly ?string $sku,
        public readonly ?string $description,
        public readonly ?string $short_description,
        public readonly float $price,
        public readonly ?float $compare_at_price,
        public readonly ?float $cost_price,
        public readonly int $quantity,
        public readonly int $low_stock_threshold,
        public readonly string $stock_status,
        public readonly bool $track_quantity,
        public readonly ?int $category_id,
        public readonly ?int $brand_id,
        public readonly ?int $tax_id,
        public readonly ?int $commission_id,
        public readonly string $status,
        public readonly bool $is_featured,
        public readonly ?UploadedFile $image,
        public readonly array $images, // array of UploadedFile
        public readonly array $attribute_ids, // array of selected attributes
        public readonly array $variants, // array of variant array payloads
        public readonly array $tag_ids, // array of tag ids
        public readonly array $related_product_ids, // array of related product ids
        public readonly ?int $created_by = null
    ) {}

    /**
     * Create DTO from request array data.
     */
    public static function fromArray(array $data, ?int $createdBy = null): self
    {
        return new self(
            name: $data['name'],
            type: $data['type'] ?? 'simple',
            sku: $data['sku'] ?? null,
            description: $data['description'] ?? null,
            short_description: $data['short_description'] ?? null,
            price: isset($data['price']) ? (float)$data['price'] : 0.00,
            compare_at_price: isset($data['compare_at_price']) && $data['compare_at_price'] !== '' ? (float)$data['compare_at_price'] : null,
            cost_price: isset($data['cost_price']) && $data['cost_price'] !== '' ? (float)$data['cost_price'] : null,
            quantity: isset($data['quantity']) ? (int)$data['quantity'] : 0,
            low_stock_threshold: isset($data['low_stock_threshold']) ? (int)$data['low_stock_threshold'] : 5,
            stock_status: $data['stock_status'] ?? 'in_stock',
            track_quantity: isset($data['track_quantity']) ? (bool)$data['track_quantity'] : true,
            category_id: isset($data['category_id']) && $data['category_id'] !== '' ? (int)$data['category_id'] : null,
            brand_id: isset($data['brand_id']) && $data['brand_id'] !== '' ? (int)$data['brand_id'] : null,
            tax_id: isset($data['tax_id']) && $data['tax_id'] !== '' ? (int)$data['tax_id'] : null,
            commission_id: isset($data['commission_id']) && $data['commission_id'] !== '' ? (int)$data['commission_id'] : null,
            status: $data['status'] ?? 'active',
            is_featured: isset($data['is_featured']) ? (bool)$data['is_featured'] : false,
            image: $data['image'] ?? null,
            images: $data['images'] ?? [],
            attribute_ids: $data['attribute_ids'] ?? [],
            variants: $data['variants'] ?? [],
            tag_ids: $data['tag_ids'] ?? [],
            related_product_ids: $data['related_product_ids'] ?? [],
            created_by: $createdBy
        );
    }
}
