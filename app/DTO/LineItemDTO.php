<?php

namespace App\DTO;

use App\ValueObject\Money;

class LineItemDTO
{
    public function __construct(
        public int $id,
        public int $productId,
        public string $name,
        public int $quantity,
        public string $currency,
        public Money $price,
        public Money $total,
    ) {
    }

    public static function make(array $data): self
    {
        return new self(
            id: $data['id'],
            productId: $data['product_id'],
            name: $data['name'],
            quantity: $data['quantity'],
            currency: $data['currency'],
            price: Money::make((float) $data['price'], $data['currency']),
            total: Money::make((float) $data['price'] * (int) $data['quantity'], $data['currency'])
        );
    }
}
