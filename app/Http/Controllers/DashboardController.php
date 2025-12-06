<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $allOrders = app(OrderService::class)->fetch();

        $orders = $allOrders;

        if ($request->filled('start') && $request->filled('end')) {
            $start = Carbon::parse($request->start)->startOfDay();
            $end = Carbon::parse($request->end)->endOfDay();

            $orders = $orders->filterByDateRange($start, $end);
        }

        return view('dashboard', [
            'kpis' => [
                'total_orders' => $allOrders->totalOrders(),
                'total_revenue' => $allOrders->totalRevenue()->formatted(),
                'top_products' => $allOrders->topProducts(),
                'revenue_daily' => $allOrders->revenueByDate(),
                'ranking_customers' => array_slice($allOrders->rankingByCustomer(), 0, 5),
            ],
            'orders' => $orders->paginateOrders(25),
        ]);
    }
}
