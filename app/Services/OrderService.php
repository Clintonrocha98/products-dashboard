<?php

namespace App\Services;

use App\Collection\OrderCollection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

class OrderService
{
    public function fetch(): OrderCollection
    {
        $cacheKey = 'orders';
        $ttl = config('services.six.cache_ttl', 600);

        $cached = cache()->get($cacheKey);

        if ($cached) {
            return OrderCollection::fromApi($cached);
        }

        try {
            $response = Http::get(config('services.six.endpoint'));
            $json = $response->json();
        } catch (Throwable $e) {
            return OrderCollection::fromApi([]);
        }

        if (!$response->ok()) {
            return OrderCollection::fromApi([]);
        }

        cache()->put($cacheKey, $json['orders'], $ttl);

        return OrderCollection::fromApi($json['orders']);
    }

    public function fakeFetch(): OrderCollection
    {
        $json = json_decode(Storage::get('orders.json'), true);

        return OrderCollection::fromApi($json['orders'] ?? []);
    }

}
