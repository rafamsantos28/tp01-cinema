@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <section class="erro">
        <h1 class="cromado">404</h1>
        <x-alerta tipo="aviso">Esta página saiu do fluxo. O endereço não existe ou o filme já não está no catálogo.</x-alerta>
        <p class="accoes">
            <a class="botao principal" href="{{ route('filmes.index') }}">Ver os filmes</a>
            <a class="botao vidro" href="{{ route('inicio') }}">Voltar ao início</a>
        </p>
    </section>
@endsection
