<?php

namespace App\Collection;

use App\DTO\OrderDTO;
use App\ValueObject\Money;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class OrderCollection extends Collection
{
    public static function fromApi(array $orders): self
    {
        return new self(
            array_map(
                fn($item) => OrderDTO::make($item['order'] ?? []),
                $orders
            )
        );
    }

    public function totalRevenue(): Money
    {
        $currency = $this->first()?->total->currency ?? 'USD';

        $total = Money::make(0, $currency);

        foreach ($this as $order) {
            $total = $total->add($order->total);
        }

        return $total;
    }

    public function totalOrders(): int
    {
        return $this->count();
    }

    public function revenueByDate(string $format = 'Y-m-d'): array
    {
        $currency = $this->first()?->total->currency ?? 'USD';

        return $this
            ->groupBy(fn($order) => $order->createdAt->format($format))
            ->map(function ($orders) use ($currency) {
                return $orders->reduce(
                    fn(Money $carry, $order) => $carry->add($order->total),
                    Money::make(0, $currency)
                );
            })
            ->toArray();
    }

    public function topProducts(int $limit = 5): array
    {
        $flat = [];
        $currency = $this->first()?->total->currency ?? 'USD';

        foreach ($this as $order) {
            foreach ($order->lineItems as $item) {
                if (!isset($flat[$item->productId])) {
                    $flat[$item->productId] = [
                        'product_id' => $item->productId,
                        'name' => $item->name,
                        'quantity' => 0,
                        'revenue' => Money::make(0, $currency),
                    ];
                }

                $flat[$item->productId]['quantity'] += $item->quantity;
                $flat[$item->productId]['revenue'] =
                    $flat[$item->productId]['revenue']->add($item->total);
            }
        }

        usort($flat, fn($a, $b) => $b['revenue']->raw() <=> $a['revenue']->raw());

        return array_slice($flat, 0, $limit);
    }

    public function paginateOrders(int $perPage = 50, ?int $page = null): LengthAwarePaginator
    {
        $page = $page ?: (LengthAwarePaginator::resolveCurrentPage() ?: 1);

        return new LengthAwarePaginator(
            items: array_slice($this->items, ($page - 1) * $perPage, $perPage),
            total: $this->count(),
            perPage: $perPage,
            currentPage: $page,
            options: ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
    }

    public function rankingByCustomer(): array
    {
        $currency = $this->first()?->total->currency ?? 'USD';
        $ranking = [];

        foreach ($this as $order) {
            $key = $order->customer->email;

            if (!isset($ranking[$key])) {
                $ranking[$key] = [
                    'name' => $order->customer->firstName,
                    'email' => $key,
                    'orders' => 0,
                    'spent' => Money::make(0, $currency),
                ];
            }

            $ranking[$key]['orders']++;
            $ranking[$key]['spent'] = $ranking[$key]['spent']->add($order->total);
        }

        usort($ranking, fn($a, $b) => $b['spent']->raw() <=> $a['spent']->raw());

        return $ranking;
    }

    public function filterByDateRange(Carbon $start, Carbon $end): self
    {
        return new self(
            $this->filter(
                fn($o) => $o->createdAt->between($start, $end)
            )->values()->all()
        );
    }
}
