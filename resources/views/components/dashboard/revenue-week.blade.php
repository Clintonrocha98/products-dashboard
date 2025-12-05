@php use Illuminate\Support\Carbon; @endphp
@props([
    'revenue' => [],
])

@php
    $recent = collect($revenue)
        ->sortKeysDesc()
        ->take(7);

    $recentTotal = $recent->sum();
@endphp

<div class="card h-100">
    <div class="card-body d-flex flex-column">

        <h5 class="card-title">Receita (últimos 7 dias)</h5>

        <ul class="list-group list-group-flush mb-2">
            @foreach ($recent as $date => $value)
                <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                    <div>
                        <small class="text-muted">
                            {{ Carbon::parse($date)->format('d/m/Y') }}
                        </small>
                    </div>

                    <div class="fw-semibold">
                        R$ {{ number_format($value, 2, ',', '.') }}
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-auto">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Total (últimos 7)</small>
                <div class="fw-bold">
                    R$ {{ number_format($recentTotal, 2, ',', '.') }}
                </div>
            </div>
        </div>

    </div>
</div>
