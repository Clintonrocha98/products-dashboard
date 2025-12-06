<?php

use App\ValueObject\Money;

it('creates a money instance with correct amount and currency', function () {
    $money = Money::make(100.50, 'USD');

    expect($money->raw())->toBe(100.50)
        ->and($money->formatted())->toBeString();
});

it('adds two money values of the same currency', function () {
    $a = Money::make(50, 'USD');
    $b = Money::make(70, 'USD');

    $result = $a->add($b);

    expect($result->raw())->toBe(120.0)
        ->and($result)->toBeInstanceOf(Money::class);
});

it('throws exception when adding money of different currencies', function () {
    $a = Money::make(10, 'USD');
    $b = Money::make(10, 'BRL');

    $a->add($b);
})->throws(InvalidArgumentException::class);

it('returns formatted value according to locale', function () {
    config()->set('app.locale', 'en_US');

    $m = Money::make(1234.56, 'USD');

    $formatted = $m->formatted();

    expect($formatted)->toBe('$1,234.56');
});

it('returns formatted value according to pt_BR locale', function () {
    config()->set('app.locale', 'pt_BR');

    $m = Money::make(1234.56, 'BRL');

    expect($m->formatted())->toContain('1.234,56');
});
