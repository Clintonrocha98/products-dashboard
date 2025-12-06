<?php
declare(strict_types=1);

use App\Collection\OrderCollection;
use Illuminate\Support\Carbon;

it('creates a collection from API orders', function () {
    $collection = OrderCollection::fromApi([orderPayload()]);

    expect($collection)->toHaveCount(1)
        ->and($collection->first()->id)->toBe(41980000);
});

it('calculates total revenue correctly', function () {
    $collection = OrderCollection::fromApi([orderPayload()]);

    $revenue = $collection->totalRevenue();

    expect($revenue->raw())->toBe(2274.47);
});

it('ranks customers by total spent', function () {
    $collection = OrderCollection::fromApi([orderPayload()]);

    $ranking = $collection->rankingByCustomer();

    expect($ranking)->toHaveCount(1)
        ->and($ranking[0]['email'])->toBe('jacobcarter699@hotmail.com')
        ->and($ranking[0]['spent']->raw())->toBe(2274.47);
});

it('returns correct top products', function () {
    $collection = OrderCollection::fromApi([orderPayload()]);

    $top = $collection->topProducts();

    expect($top)->toHaveCount(2)
        ->and($top[0]['product_id'])->toBe(25951964);
});

it('groups revenue by date', function () {
    $collection = OrderCollection::fromApi([orderPayload()]);

    $result = $collection->revenueByDate();

    expect($result)->toBeArray()
        ->and($result)->toHaveKey('2025-11-03')
        ->and($result['2025-11-03']->raw())->toBe(2274.47);
});

it('counts total orders correctly', function () {
    $collection = OrderCollection::fromApi([orderPayload(), orderPayload()]);

    expect($collection->totalOrders())->toBe(2);
});

it('filters orders by date range', function () {
    $payload = orderPayload();

    $payloadA = $payload;
    $payloadA['order']['created_at'] = '2025-11-01 10:00:00-03:00';

    $payloadB = $payload;
    $payloadB['order']['created_at'] = '2025-11-10 10:00:00-03:00';

    $collection = OrderCollection::fromApi([$payloadA, $payloadB]);

    $start = Carbon::parse('2025-11-05');
    $end = Carbon::parse('2025-11-30');

    $filtered = $collection->filterByDateRange($start, $end);

    expect($filtered)->toHaveCount(1)
        ->and($filtered->first()->createdAt->toDateString())->toBe('2025-11-10');
});

it('paginates orders correctly', function () {
    $orders = array_fill(0, 60, orderPayload());
    $collection = OrderCollection::fromApi($orders);

    $paginated = $collection->paginateOrders(25, page: 2);

    expect($paginated->items())->toHaveCount(25)
        ->and($paginated->currentPage())->toBe(2)
        ->and($paginated->total())->toBe(60);
});
