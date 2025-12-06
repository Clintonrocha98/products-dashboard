@props([
    'products' => [],
])

@php
    $labels = collect($products)->pluck('name');
    $values = collect($products)->pluck('revenue')->map(fn($money) => $money->raw());
@endphp

<div class="card h-100">
    <div class="card-body">

        <h5 class="card-title">Top Products (Receita)</h5>

        <canvas id="topProductsChart" height="150"></canvas>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const ctx = document.getElementById('topProductsChart');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: @json($labels),
                        datasets: [{
                            label: 'Receita (R$)',
                            data: @json($values),
                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback(value) {
                                        return 'US$ ' + value.toLocaleString('en');
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>

    </div>
</div>
