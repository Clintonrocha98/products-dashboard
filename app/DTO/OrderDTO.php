<?php

namespace App\DTO;

use Illuminate\Support\Carbon;

class OrderDTO
{
    /**
     * @param  LineItemDTO[]  $lineItems
     */
    public function __construct(
        public int $id,
        public string $email,
        public Carbon $createdAt,
        public float $total,
        public array $lineItems,
        public CustomerDTO $customer,
    ) {
    }

    public static function make(array $data): self
    {
        return new self(
            id: $data['id'],
            email: $data['email'],
            createdAt: Carbon::parse($data['created_at']),
            total: (float) str_replace(',', '', $data['total_price']),
            lineItems: array_map(
                fn($li) => LineItemDTO::make($li),
                $data['line_items']
            ),
            customer: CustomerDTO::make($data['customer']),
        );
    }
}
