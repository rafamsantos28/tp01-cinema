<?php

namespace App\Http\Controllers;

use App\Models\Filme;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmeController extends Controller
{
    public function index(Request $request): View
    {
        $genero = $request->query('genero');

        $filmes = Filme::with('realizador')
            ->when($genero, fn ($consulta) => $consulta->where('genero', $genero))
            ->orderByDesc('ano')
            ->orderBy('titulo')
            ->get();

        return view('filmes.index', [
            'filmes' => $filmes,
            'genero' => $genero,
            'generos' => Filme::select('genero')->distinct()->orderBy('genero')->pluck('genero'),
        ]);
    }

    public function show(Filme $filme): View
    {
        $filme->load('realizador');

        $outros = $filme->realizador->filmes()
            ->whereKeyNot($filme->id)
            ->orderBy('ano')
            ->get();

        return view('filmes.show', [
            'filme' => $filme,
            'outros' => $outros,
        ]);
    }
}
