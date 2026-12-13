@extends('layouts.app')

@section('titulo', 'Realizadores')

@section('conteudo')
    <section class="bloco cabecalho">
        <h1 class="cromado">Realizadores</h1>
        <p class="discreto">Quem está por trás dos filmes do catálogo.</p>
    </section>

    <section class="bloco">
        <div class="grelha-realizadores">
            @foreach ($realizadores as $realizador)
                <a class="painel" href="{{ route('realizadores.show', $realizador->slug) }}">
                    <span class="inicial" aria-hidden="true">{{ mb_substr($realizador->nome, 0, 1) }}</span>
                    <strong>{{ $realizador->nome }}</strong>
                    <span class="discreto">{{ $realizador->nacionalidade }} · {{ $realizador->ano_nascimento }}</span>
                    <span class="contagem">{{ $realizador->filmes_count }} {{ $realizador->filmes_count === 1 ? 'filme' : 'filmes' }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endsection
