@props([
    'title',
    'value',
    'border' => 'primary',
])

<div class="card border-{{ $border }}">
    <div class="card-body">
        <h5 class="card-title">{{ $title }}</h5>
        <p class="card-text fs-4">{{ $value }}</p>
    </div>
</div>
