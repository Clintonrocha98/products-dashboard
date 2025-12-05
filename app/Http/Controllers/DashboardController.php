<?php

namespace App\Http\Controllers;

use App\Services\OrderService;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $orders = app(OrderService::class)->fetch();

        return view('dashboard', [
            'kpis' => [
                'total_orders' => $orders?->totalOrders(),
                'total_revenue' => $orders?->totalRevenue(),
                'top_products' => $orders?->topProducts(),
                'revenue_daily' => $orders?->revenueByDate(),
            ],
            'orders' => $orders?->paginateOrders(25),
        ]);
    }
}
