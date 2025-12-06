<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

pest()->extend(Tests\TestCase::class)
    // ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature', 'Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function orderPayload(): array
{
    return [
        'order' => [
            'id' => 41980000,
            'email' => 'jacobcarter699@hotmail.com',
            'created_at' => '2025-11-03 19:45:02-03:00',
            'currency' => 'USD',
            'total_price' => '2,274.47',

            'customer' => [
                'id'=> 123456789,
                'first_name' => 'Jacob',
                'last_name' => 'Carter',
                'email' => 'jacobcarter699@hotmail.com',
            ],

            'line_items' => [
                [
                    'id' => 987654321,
                    'product_id' => 25951964,
                    'name' => 'FloraSlim 12 Bottles',
                    'quantity' => 1,
                    "price" => 2169.47,
                    'total_price' => '2,169.47',
                ],
                [
                    'id' => 987654322,
                    'product_id' => 27189352,
                    'name' => 'Priority Shipping',
                    'quantity' => 1,
                    "price" => 105.00,
                    'total_price' => '105.00',
                ],
            ],
        ],
    ];
}
