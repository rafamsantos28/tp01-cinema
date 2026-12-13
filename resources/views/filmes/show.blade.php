@extends('layouts.app')

@section('titulo', $filme->titulo)

@section('conteudo')
    <section class="hero hero-ficha">
        @if ($filme->fundo_url)
            <div class="hero-fundo" style="background-image: url('{{ $filme->fundo_url }}')"></div>
        @endif
        <div class="hero-sombra"></div>
        <div class="hero-conteudo">
            <img class="hero-cartaz" src="{{ $filme->cartaz_url }}" alt="Cartaz de {{ $filme->titulo }}">
            <div class="hero-texto">
                <p class="migalhas"><a href="{{ route('filmes.index') }}">Filmes</a> / <a href="{{ route('filmes.index', ['genero' => $filme->genero]) }}">{{ $filme->genero }}</a></p>
                <h1 class="hero-titulo cromado">{{ $filme->titulo }}</h1>
                <p class="meta">
                    <span>{{ $filme->ano }}</span>
                    <span>{{ $filme->genero }}</span>
                    <span>{{ $filme->duracaoFormatada() }}</span>
                    <x-classificacao :valor="$filme->classificacao" />
                </p>
                <p class="sinopse">{{ $filme->sinopse }}</p>

                <dl class="dados">
                    <dt>Realização</dt>
                    <dd><a href="{{ route('realizadores.show', $filme->realizador->slug) }}">{{ $filme->realizador->nome }}</a></dd>
                    <dt>Duração</dt>
                    <dd>{{ $filme->duracao }} minutos</dd>
                    <dt>No catálogo desde</dt>
                    <dd>{{ $filme->adicionado_em->format('d/m/Y') }}</dd>
                </dl>
            </div>
        </div>
    </section>

    @if ($outros->isNotEmpty())
        <section class="bloco">
            <div class="bloco-topo">
                <h2>Mais de {{ $filme->realizador->nome }}</h2>
                <a href="{{ route('realizadores.show', $filme->realizador->slug) }}">Ver filmografia</a>
            </div>
            <div class="grelha">
                @foreach ($outros as $outro)
                    <x-cartao-filme :filme="$outro" :mostrar-realizador="false" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
