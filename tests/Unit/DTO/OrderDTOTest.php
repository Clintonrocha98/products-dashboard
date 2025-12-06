<?php

use App\DTO\OrderDTO;

it('creates an OrderDTO correctly from API array', function () {
    $dto = OrderDTO::make(orderPayload()['order']);

    expect($dto->id)->toBe(41980000)
        ->and($dto->email)->toBe('jacobcarter699@hotmail.com')
        ->and($dto->currency)->toBe('USD')
        ->and($dto->customer->firstName)->toBe('Jacob')
        ->and($dto->customer->email)->toBe('jacobcarter699@hotmail.com');
});
