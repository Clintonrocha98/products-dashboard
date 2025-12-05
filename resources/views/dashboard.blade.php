<x-layout>
    <div class="container my-4">
        <h1 class="mb-4">Dashboard de Pedidos</h1>

        <div class="row mb-4 g-3">
            <div class="col-md-6 ">
                <x-dashboard.kpi-card
                    title="Total de Pedidos"
                    :value="$kpis['total_orders']"
                    border="primary"
                />
            </div>

            <div class="col-md-6">
                <x-dashboard.kpi-card
                    title="Receita Total"
                    :value="number_format($kpis['total_revenue'], 2, ',', '.')"
                    border="success"
                />
            </div>
        </div>

        <div class="row mb-4 g-3">

            <div class="col-md-8">
                <x-dashboard.top-products :products="$kpis['top_products']"/>
            </div>

            <div class="col-md-4">
                <x-dashboard.revenue-week :revenue="$kpis['revenue_daily']"/>
            </div>
        </div>

        <h2 class="mb-3">Lista de Pedidos</h2>

        <x-dashboard.orders-table :orders="$orders"/>

    </div>

</x-layout>
