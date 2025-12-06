@php use App\ValueObject\Money;use Illuminate\Support\Carbon; @endphp
@props([
    'revenue' => [],
])

@php
    $recent = collect($revenue)
     ->sortKeysDesc()
     ->take(7);

     $currency = collect($revenue)->first()?->currency ?? 'USD';

     $recentTotal = $recent->reduce(
         fn (Money $carry, Money $value) => $carry->add($value),
         Money::make(0, $currency)
     );
@endphp

<div class="card h-100">
    <div class="card-body d-flex flex-column">

        <h5 class="card-title">Receita (últimos 7 dias)</h5>

        <ul class="list-group list-group-flush mb-2 px-0">
            @foreach ($recent as $date => $value)
                <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-0 w-100">
                    <div class="text-start">
                        <small class="text-muted">
                            {{ Carbon::parse($date)->format('d/m/Y') }}
                        </small>
                    </div>

                    <div class="fw-semibold text-end">
                        {{ $value->formatted() }}
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-auto">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Total (últimos 7)</small>
                <div class="fw-bold">
                    {{ $recentTotal->formatted() }}
                </div>
            </div>
        </div>

    </div>
</div>
