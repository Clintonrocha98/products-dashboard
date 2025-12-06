<?php

namespace App\DTO;

use App\ValueObject\Money;
use Illuminate\Support\Carbon;

class OrderDTO
{
    /**
     * @param  LineItemDTO[]  $lineItems
     */
    public function __construct(
        public int $id,
        public string $email,
        public string $currency,
        public Carbon $createdAt,
        public Money $total,
        public array $lineItems,
        public CustomerDTO $customer,
    ) {
    }

    public static function make(array $data): self
    {
        return new self(
            id: $data['id'],
            email: $data['email'],
            currency: $data['currency'],
            createdAt: Carbon::parse($data['created_at']),
            total: Money::make(self::normalizeNumber($data['total_price']), $data['currency']),
            lineItems: array_map(
                fn($item) => LineItemDTO::make([
                    ...$item,
                    'currency' => $data['currency']
                ]),
                $data['line_items']
            ),
            customer: CustomerDTO::make($data['customer']),
        );
    }

    private static function normalizeNumber(string $value): float
    {
        $value = str_replace(',', '', $value);
        $value = str_replace(',', '.', $value);
        return (float) $value;
    }
}
