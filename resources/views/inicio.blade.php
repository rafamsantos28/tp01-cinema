@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    @if ($destaque)
        <section class="hero">
            <div class="hero-fundo" style="background-image: url('{{ $destaque->fundo_url }}')"></div>
            <div class="hero-sombra"></div>
            <div class="hero-conteudo">
                <div class="hero-texto">
                    <span class="chip">Em destaque</span>
                    <h1 class="hero-titulo cromado">{{ $destaque->titulo }}</h1>
                    <p class="meta">
                        <span>{{ $destaque->ano }}</span>
                        <span>{{ $destaque->genero }}</span>
                        <span>{{ $destaque->duracaoFormatada() }}</span>
                        <x-classificacao :valor="$destaque->classificacao" />
                    </p>
                    <p class="sinopse curta">{{ $destaque->sinopse }}</p>
                    <p class="accoes">
                        <a class="botao principal" href="{{ route('filmes.show', $destaque->id) }}">Ver o filme</a>
                        <a class="botao vidro" href="{{ route('realizadores.show', $destaque->realizador->slug) }}">De {{ $destaque->realizador->nome }}</a>
                    </p>
                </div>
                <img class="hero-cartaz" src="{{ $destaque->cartaz_url }}" alt="Cartaz de {{ $destaque->titulo }}">
            </div>
        </section>
    @endif

    <section class="bloco">
        <div class="bloco-topo">
            <h2>Adicionados recentemente</h2>
            <a href="{{ route('filmes.index') }}">Ver todos</a>
        </div>
        <div class="grelha">
            @foreach ($recentes as $filme)
                <x-cartao-filme :filme="$filme" />
            @endforeach
        </div>
    </section>

    <section class="bloco">
        <div class="bloco-topo">
            <h2>Realizadores</h2>
            <a href="{{ route('realizadores.index') }}">Ver todos</a>
        </div>
        <ul class="lista-realizadores">
            @foreach ($realizadores as $realizador)
                <li>
                    <a href="{{ route('realizadores.show', $realizador->slug) }}">
                        <span>{{ $realizador->nome }}</span>
                        <span class="discreto">{{ $realizador->filmes_count }} {{ $realizador->filmes_count === 1 ? 'filme' : 'filmes' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
