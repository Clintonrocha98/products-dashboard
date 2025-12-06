@props([
    'rankingCustomers' => [],
])

<div class="card h-100 mb-4">
    <div class="card-body">
        <h5 class="card-title">Top Clientes</h5>

        <ul class="list-group">
            @forelse ($rankingCustomers as $customer)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <div>{{ $customer['name'] }}</div>
                        <small class="text-muted">{{ $customer['email'] }}</small>
                    </div>

                    <div class="text-end">
                        <div>{{ $customer['spent']->formatted() }}</div>
                        <small>{{ $customer['orders'] }} pedidos</small>
                    </div>
                </li>
            @empty
                <li class="list-group-item text-center">Nenhum cliente encontrado.</li>
            @endforelse
        </ul>
    </div>
</div>
