@props([
    'products' => [],
])

<div class="card h-100">
    <div class="card-body">
        <h5 class="card-title">Top Products</h5>

        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th class="text-center">Quantidade</th>
                    <th class="text-end">Receita</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($products as $p)
                    <tr>
                        <td class="align-middle">{{ $p['name'] }}</td>
                        <td class="align-middle text-center">{{ $p['quantity'] }}</td>
                        <td class="align-middle text-end">
                            R$ {{ number_format($p['revenue'], 2, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
