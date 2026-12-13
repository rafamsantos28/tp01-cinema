<?php

namespace App\Http\Controllers;

use App\Models\Filme;
use App\Models\Realizador;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        $destaque = Filme::with('realizador')
            ->whereNotNull('fundo_url')
            ->orderByDesc('ano')
            ->orderByDesc('duracao')
            ->first();

        $recentes = Filme::with('realizador')
            ->orderByDesc('adicionado_em')
            ->orderByDesc('ano')
            ->limit(6)
            ->get();

        return view('inicio', [
            'destaque' => $destaque,
            'recentes' => $recentes,
            'realizadores' => Realizador::withCount('filmes')->orderByDesc('filmes_count')->orderBy('nome')->get(),
        ]);
    }
}
