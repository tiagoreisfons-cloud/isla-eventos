@props(['evento'])

<article {{ $attributes->merge(['class' => 'cartao']) }}>
    @if ($evento->tipo)
        <span class="etiqueta etiqueta-{{ $evento->tipo->slug }}">
            <a href="{{ route('tipos.show', $evento->tipo->slug) }}">{{ $evento->tipo->nome }}</a>
        </span>
    @endif

    <h3>
        <a href="{{ route('eventos.show', $evento->id) }}">{{ $evento->titulo }}</a>
    </h3>

    <p>{{ $evento->data->format('d/m/Y') }} · {{ $evento->local }}</p>
</article>