<?php

namespace Database\Seeders;

use App\Models\Realizador;
use Illuminate\Database\Seeder;

class RealizadorSeeder extends Seeder
{
    public function run(): void
    {
        $realizadores = [
            ['James Wan', 'james-wan', 'Australiano', 1977,
                'Nasceu na Malásia e cresceu na Austrália. Criou três das sagas de terror mais rentáveis de sempre: Saw, Insidious e The Conjuring.'],
            ['Leigh Whannell', 'leigh-whannell', 'Australiano', 1977,
                'Escreveu Saw e Insidious com James Wan, o colega da escola de cinema. Estreou-se na realização com o terceiro capítulo de Insidious e mais tarde fez O Homem Invisível.'],
            ['Patrick Wilson', 'patrick-wilson', 'Norte-americano', 1973,
                'Durante anos foi o Josh Lambert de Insidious. Em A Porta Vermelha passou também para trás da câmara, na sua estreia como realizador.'],
            ['Luc Besson', 'luc-besson', 'Francês', 1959,
                'Realizador de Léon, O Quinto Elemento e Lucy. Escreveu os livros de Artur e os Minimeus e adaptou-os ele próprio ao cinema, misturando imagem real e animação.'],
            ['Renny Harlin', 'renny-harlin', 'Finlandês', 1959,
                'Fez carreira em Hollywood com Assalto ao Aeroporto, Cliffhanger e Deep Blue Sea. Nos últimos anos filmou de seguida a trilogia Os Estranhos e regressou aos tubarões em Águas Profundas.'],
            ['Christopher Nolan', 'christopher-nolan', 'Britânico', 1970,
                'Nascido em Londres, é conhecido por histórias que brincam com o tempo e a memória, quase sempre filmadas em película e com o mínimo de efeitos digitais.'],
            ['Scott Derrickson', 'scott-derrickson', 'Norte-americano', 1966,
                'Começou no terror com O Exorcismo de Emily Rose e Sinistro, passou pela Marvel com Doutor Estranho e voltou ao género com O Telefone Negro.'],
            ['Wes Craven', 'wes-craven', 'Norte-americano', 1939,
                'Criou Freddy Krueger em Pesadelo em Elm Street e reinventou o slasher com Gritos. Gritos 4 foi o último filme que realizou, antes de morrer em 2015.'],
            ['Kenneth Lonergan', 'kenneth-lonergan', 'Norte-americano', 1962,
                'Dramaturgo e argumentista de Nova Iorque. Manchester by the Sea, o seu terceiro filme, valeu-lhe o Óscar de Melhor Argumento Original.'],
            ['Steven Spielberg', 'steven-spielberg', 'Norte-americano', 1946,
                'Autor de Tubarão, E.T., Parque Jurássico e A Lista de Schindler. Com O Dia da Revelação volta aos extraterrestres, um tema que o acompanha desde Encontros Imediatos do Terceiro Grau.'],
            ['Zach Cregger', 'zach-cregger', 'Norte-americano', 1981,
                null],
        ];

        foreach ($realizadores as [$nome, $slug, $nacionalidade, $ano, $biografia]) {
            Realizador::create([
                'nome' => $nome,
                'slug' => $slug,
                'nacionalidade' => $nacionalidade,
                'ano_nascimento' => $ano,
                'biografia' => $biografia,
            ]);
        }
    }
}
