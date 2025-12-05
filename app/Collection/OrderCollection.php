<?php

namespace App\Collection;

use App\DTO\OrderDTO;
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

    public function totalRevenue(): float
    {
        return $this->sum(fn($order) => $order->total);
    }

    public function totalOrders(): int
    {
        return $this->count();
    }

    public function revenueByDate(string $format = 'Y-m-d'): array
    {
        return $this
            ->groupBy(fn($order) => $order->createdAt->format($format))
            ->map(fn($orders) => $orders->sum(fn($order) => $order->total))
            ->toArray();
    }

    public function topProducts(int $limit = 5): array
    {
        $flat = [];

        foreach ($this as $order) {
            foreach ($order->lineItems as $li) {
                if (!isset($flat[$li->productId])) {
                    $flat[$li->productId] = [
                        'product_id' => $li->productId,
                        'name' => $li->name,
                        'quantity' => 0,
                        'revenue' => 0.0,
                    ];
                }

                $flat[$li->productId]['quantity'] += $li->quantity;
                $flat[$li->productId]['revenue'] += $li->total;
            }
        }

        usort($flat, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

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
        $ranking = [];

        /** @var OrderDTO $order */
        foreach ($this as $order) {
            if (!isset($ranking[$order->customer->email])) {
                $ranking[$order->customer->email] = [
                    'email' => $order->customer->email,
                    'orders' => 0,
                    'spent' => 0.0,
                ];
            }

            $ranking[$order->customer->email]['orders']++;
            $ranking[$order->customer->email]['spent'] += $order->total;
        }

        usort($ranking, fn($a, $b) => $b['spent'] <=> $a['spent']);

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
