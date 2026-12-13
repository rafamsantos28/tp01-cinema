<?php

namespace App\Http\Controllers;

use App\Models\Realizador;
use Illuminate\View\View;

class RealizadorController extends Controller
{
    public function index(): View
    {
        return view('realizadores.index', [
            'realizadores' => Realizador::withCount('filmes')->orderBy('nome')->get(),
        ]);
    }

    public function show(Realizador $realizador): View
    {
        return view('realizadores.show', [
            'realizador' => $realizador,
            'filmes' => $realizador->filmes()->orderBy('ano')->get(),
        ]);
    }
}
