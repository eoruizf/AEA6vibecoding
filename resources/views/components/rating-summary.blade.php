@props(['average' => null, 'count' => 0])
@php($roundedAverage = $average !== null ? (int) round((float) $average) : 0)

<div class="rating-summary">
    @if($count > 0)
        <span class="rating-stars" aria-label="{{ number_format((float) $average, 1) }} de 5 estrellas">{{ str_repeat('★', $roundedAverage) }}{{ str_repeat('☆', 5 - $roundedAverage) }}</span>
        <span><strong>{{ number_format((float) $average, 1) }}</strong> · {{ $count }} {{ $count === 1 ? 'valoración' : 'valoraciones' }}</span>
    @else
        <span class="muted">Aún sin valoraciones</span>
    @endif
</div>
