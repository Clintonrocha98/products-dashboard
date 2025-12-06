<?php

namespace App\ValueObject;

use InvalidArgumentException;
use NumberFormatter;

final readonly class Money
{
    public function __construct(
        private float $amount,
        private string $currency
    ) {
    }

    public static function make(float $amount, string $currency): self
    {
        return new self($amount, $currency);
    }

    public function raw(): float
    {
        return $this->amount;
    }

    public function formatted(): string
    {
        $locale = config('app.locale', 'en_US');
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($this->amount, $this->currency);
    }

    public function add(Money $other): self
    {
        if ($other->currency !== $this->currency) {
            throw new InvalidArgumentException('Moedas diferentes não podem ser somadas.');
        }

        return new self($this->amount + $other->amount, $this->currency);
    }

}
