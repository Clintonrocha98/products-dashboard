@php use App\DTO\OrderDTO; @endphp
@props([
    'orders',
])

@php
    /** @var OrderDTO[] $orders */
@endphp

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
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer->firstName . ' ' . $order->customer->lastName }}</td>
                        <td>{{ $order->email }}</td>
                        <td>{{ $order->createdAt->format('d/m/Y H:i') }}</td>
                        <td>R$ {{ number_format($order->total, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>


<div class="mt-3">
    {{ $orders->onEachSide(1)->links() }}
</div>
