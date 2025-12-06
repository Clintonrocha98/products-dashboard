@php use App\DTO\OrderDTO; @endphp
@props([
    'orders',
])

@php
    /** @var OrderDTO[] $orders */
@endphp
<form method="GET" class="row g-2 mb-3 d-flex justify-content-end align-items-center">
    <div class="col-auto">
        <label class="form-label mb-0">Intervalo: </label>
    </div>
    <div class="col-auto">
        <input type="date" name="start" value="{{ request('start') }}" class="form-control">
    </div>
    <div class="col-auto">
        <input type="date" name="end" value="{{ request('end') }}" class="form-control">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filtrar</button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Criado em</th>
                    <th>Total</th>
                </tr>
                </thead>

                <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer->firstName . ' ' . $order->customer->lastName }}</td>
                        <td>{{ $order->email }}</td>
                        <td>{{ $order->createdAt->format('d/m/Y') }}</td>
                        <td>{{ $order->total->formatted() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Nenhum pedido encontrado.</td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>


<div class="mt-3">
    {{ $orders->onEachSide(1)->links() }}
</div>
