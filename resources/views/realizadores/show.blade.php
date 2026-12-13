@extends('layouts.app')

@section('titulo', $realizador->nome)

@section('conteudo')
    <section class="bloco cabecalho perfil">
        <p class="migalhas"><a href="{{ route('realizadores.index') }}">Realizadores</a> / {{ $realizador->nome }}</p>
        <span class="chip">Realizador</span>
        <h1 class="cromado">{{ $realizador->nome }}</h1>
        <p class="meta">
            <span>{{ $realizador->nacionalidade }}</span>
            <span>Nasceu em {{ $realizador->ano_nascimento }}</span>
            <span>{{ $filmes->count() }} {{ $filmes->count() === 1 ? 'filme' : 'filmes' }} no catálogo</span>
        </p>
        @if ($realizador->biografia)
            <p class="sinopse">{{ $realizador->biografia }}</p>
        @endif
    </section>

    <section class="bloco">
        <div class="bloco-topo">
            <h2>Filmografia</h2>
        </div>
        @if ($filmes->isEmpty())
            <x-alerta>Ainda não há filmes deste realizador no catálogo.</x-alerta>
        @else
            <div class="grelha">
                @foreach ($filmes as $filme)
                    <x-cartao-filme :filme="$filme" :mostrar-realizador="false" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
