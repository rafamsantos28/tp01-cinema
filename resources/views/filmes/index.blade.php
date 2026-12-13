@extends('layouts.app')

@section('titulo', $genero ? 'Filmes de ' . $genero : 'Filmes')

@section('conteudo')
    <section class="bloco cabecalho">
        <h1 class="cromado">Filmes</h1>
        <p class="discreto">
            {{ $filmes->count() }} {{ $filmes->count() === 1 ? 'filme' : 'filmes' }}
            @if ($genero) de {{ $genero }} @else no catálogo @endif
        </p>

        <nav class="filtro" aria-label="Filtrar por género">
            <a href="{{ route('filmes.index') }}" @unless ($genero) aria-current="true" @endunless>Todos</a>
            @foreach ($generos as $g)
                <a href="{{ route('filmes.index', ['genero' => $g]) }}"
                   @if ($genero === $g) aria-current="true" @endif>{{ $g }}</a>
            @endforeach
        </nav>
    </section>

    <section class="bloco">
        @if ($filmes->isEmpty())
            <x-alerta tipo="aviso">Não há filmes do género «{{ $genero }}». Experimenta outro filtro.</x-alerta>
        @else
            <div class="grelha">
                @foreach ($filmes as $filme)
                    <x-cartao-filme :filme="$filme" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
