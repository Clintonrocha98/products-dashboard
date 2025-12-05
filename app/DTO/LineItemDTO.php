<?php

namespace App\DTO;

class LineItemDTO
{
    public function __construct(
        public int $id,
        public int $productId,
        public string $name,
        public int $quantity,
        public float $price,
        public float $total,
    ) {
    }

    public static function make(array $data): self
    {
        return new self(
            id: $data['id'],
            productId: $data['product_id'],
            name: $data['name'],
            quantity: $data['quantity'],
            price: (float) $data['price'],
            total: (float) $data['price'] * $data['quantity'],
        );
    }
}
