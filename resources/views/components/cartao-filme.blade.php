@props(['filme', 'mostrarRealizador' => true])
<a {{ $attributes->merge(['class' => 'cartao']) }} href="{{ route('filmes.show', $filme->id) }}">
    <img class="cartao-img" src="{{ $filme->cartaz_url }}" alt="Cartaz de {{ $filme->titulo }}" loading="lazy">
    <span class="cartao-info">
        <x-classificacao :valor="$filme->classificacao" />
        <span class="cartao-texto">
            <strong>{{ $filme->titulo }}</strong>
            <span>
                {{ $filme->ano }} · {{ $filme->duracaoFormatada() }}
                @if ($mostrarRealizador)
                    <br>{{ $filme->realizador->nome }}
                @endif
            </span>
        </span>
    </span>
</a>
