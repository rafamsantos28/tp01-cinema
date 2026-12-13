<?php

namespace Database\Seeders;

use App\Models\Filme;
use App\Models\Realizador;
use Illuminate\Database\Seeder;

class FilmeSeeder extends Seeder
{
    /**
     * Filmes do catálogo da Razonne+ (cartazes e fundos no Storage da Razonne+).
     */
    private const STORAGE = 'https://yyzncvrzdedbmpsccbng.supabase.co/storage/v1/object/public/';

    public function run(): void
    {
        $realizadores = Realizador::pluck('id', 'slug');

        $filmes = [
            ['james-wan', 'Insidious', 'Terror', 2010, 103, '16+', '2026-12-04',
                'cartazes/insidious.jpg', 'fundos/insidious.jpg',
                'O casal Renai e Josh Lambert (Rose Byrne e Patrick Wilson) muda-se para uma nova casa nos subúrbios, com os seus três filhos pequenos. Após um pequeno acidente, Dalton (Ty Simpkins), o filho mais velho, entra num coma profundo que nenhum exame médico consegue explicar.'],
            ['james-wan', 'Insidious: Capítulo 2', 'Terror', 2013, 105, '16+', '2026-11-24',
                'cartazes/474176.jpeg', 'fundos/insidious-capitulo-2.jpg',
                'Passaram-se dois anos desde que Renai e Josh Lambert viveram o pior pesadelo das suas vidas, quando o filho mais velho entrou num coma inexplicável. Aterrorizados com o problema e com eventos anormais que não paravam de acontecer à sua volta, recorreram aos serviços de uma médium que lhes explicou que a alma da criança, perseguida por espíritos malignos, estava aprisionada numa dimensão intermédia e que apenas o pai a poderia salvar.'],
            ['leigh-whannell', 'Insidious: Capítulo 3', 'Terror', 2015, 97, '16+', '2026-12-04',
                'cartazes/insidious-capitulo-3.jpg', 'fundos/insidious-capitulo-3.jpg',
                'Um ano e meio após a morte da mãe, a jovem Quinn (Stefanie Scott) ainda não superou a sensação de perda e solidão. Por vezes, quando está sozinha no seu quarto, sente a presença da mãe e não consegue afastar o desejo de falar com ela e de a manter por perto.'],
            ['patrick-wilson', 'Insidious: A Porta Vermelha', 'Terror', 2023, 107, '16+', '2026-11-24',
                'cartazes/796583.jpeg', 'fundos/insidious-a-porta-vermelha.jpg',
                'Segue a família Lambert, dez anos passados sobre os eventos traumáticos que vivenciaram com Dalton, o filho mais velho. Dalton, agora prestes a entrar na universidade, não se recorda das circunstâncias que o levaram a entrar num coma inexplicável quando era apenas uma criança e que levou os pais, em desespero, a recorrerem aos serviços de uma espírita.'],
            ['luc-besson', 'Artur e os Minimeus', 'Animação', 2006, 102, '4+', '2026-12-04',
                'cartazes/artur-e-os-minimeus.jpg', 'fundos/artur-e-os-minimeus.jpg',
                'Como qualquer rapaz da sua idade, Artur fica fascinado com as histórias que a avó lhe conta antes de adormecer. Os seus sonhos são povoados por tribos africanas e invenções incríveis. Mas e se todas essas histórias fossem verdadeiras? E se houvesse mesmo um tesouro escondido algures?'],
            ['luc-besson', 'Artur e a Vingança de Maltazard', 'Animação', 2009, 93, '6+', '2026-12-04',
                'cartazes/artur-e-a-vinganca-de-maltazard.jpg', 'fundos/artur-e-a-vinganca-de-maltazard.jpg',
                'Depois de longos meses de espera, chega finalmente o fim do décimo ciclo da Lua. Artur pode regressar ao mundo dos Minimeus e reencontrar Selénia, a princesa que nunca conseguiu esquecer. No pequeníssimo mundo subterrâneo, todos se preparam para o receber com uma enorme festa de boas-vindas.'],
            ['luc-besson', 'Artur 3: A Guerra dos Dois Mundos', 'Animação', 2010, 100, 'Todos', '2026-12-04',
                'cartazes/artur-3-a-guerra-dos-dois-mundos.jpg', 'fundos/artur-3-a-guerra-dos-dois-mundos.jpg',
                'Maltazard tem agora dois metros de altura e quer formar um exército de gigantes para dominar o mundo. Artur, ainda do tamanho de um Minimeu, tem de recuperar o seu tamanho normal para o travar, com a ajuda de Selénia e Betameche.'],
            ['renny-harlin', 'Os Estranhos: Capítulo 1', 'Terror', 2024, 91, '16+', '2026-11-24',
                'cartazes/0cbe09548f17c71b723d579c2289a8f6be3a05d0c2a6cdae70c3930e84db1e90.jpg', 'fundos/os-estranhos-capitulo-1.jpg',
                'Quando o carro de Maya e Gregory avaria no meio de uma floresta do Oregon (EUA), o casal resolve usar a aplicação da Airbnb para encontrar um lugar que lhes sirva de abrigo até à manhã seguinte. Tudo parece estar sob controlo na pequena cabana de madeira que conseguiram encontrar, até que três psicopatas mascarados lhes aparecem à porta, dando início a uma noite de puro desespero e horror.'],
            ['renny-harlin', 'Os Estranhos: Capítulo 2', 'Terror', 2025, 98, '16+', '2026-11-24',
                'cartazes/images%20(2).jpeg', 'fundos/os-estranhos-capitulo-2.jpg',
                'O pesadelo de Maya começou quando, durante uma viagem pelo Oregon (no Pacífico Noroeste dos EUA) com Gregory, o namorado, o carro avariou no meio de uma floresta e ambos cometeram o maior erro das suas vidas: recorrer à aplicação Airbnb para encontrar um lugar para passar a noite.'],
            ['renny-harlin', 'Os Estranhos: Capítulo 3', 'Terror', 2026, 91, '16+', '2026-11-24',
                'cartazes/85853f072d458724c9db076e657707b8bd9d0035d588d377afc58a5dd44ef5cf.jpg', 'fundos/os-estranhos-capitulo-3.jpg',
                'Ainda assombrada pelas imagens dos três estranhos que a atacaram anos antes, Maya tenta superar o trauma e avançar com a sua vida o melhor que consegue. Mas, quando um convite a leva a uma propriedade isolada junto a um lago, depressa percebe que foi conduzida novamente à presença dos seus torturadores.'],
            ['renny-harlin', 'Águas Profundas', 'Suspense', 2026, 106, '14+', '2026-12-04',
                'cartazes/aguas-profundas.jpg', 'fundos/aguas-profundas.jpg',
                'Um voo de Los Angeles para Xangai despenha-se no meio do Oceano Pacífico depois de um incêndio no porão. Divididos em três secções do avião, tripulação e passageiros têm de sobreviver com a ameaça de tubarões mortíferos por baixo deles.'],
            ['christopher-nolan', 'Oppenheimer', 'Drama', 2023, 180, '14+', '2026-11-18',
                'cartazes/images%20(1).jpeg', 'fundos/oppenheimer.jpg',
                'O físico teórico J. Robert Oppenheimer foi o cientista que, ao abrigo do Manhattan Project, chefiou o laboratório de Los Alamos durante a Segunda Grande Guerra, onde foi desenvolvida a bomba atómica. É um legado complicado, com o qual o próprio tentou lidar ainda em vida.'],
            ['scott-derrickson', 'O Telefone Negro', 'Terror', 2021, 103, '16+', '2026-11-24',
                'cartazes/773516.jpeg', 'fundos/o-telefone-negro.jpg',
                'Finney Shaw, de 13 anos, é raptado por um assassino em série quando regressava da escola. Enclausurado numa cave insonorizada, o rapaz vive momentos de puro terror. É então que repara que ali existe um telefone antigo que, mesmo desactivado, começa a tocar.'],
            ['wes-craven', 'Gritos 4', 'Terror', 2011, 110, '16+', '2026-11-24',
                'cartazes/357204.jpeg', 'fundos/gritos-4.jpg',
                'Dez anos após o trágico incidente que assolou a pequena comunidade de Woodsboro, Sidney Prescott regressa à cidade com dois propósitos em mente: promover o seu livro de auto-ajuda e enfrentar os traumas que o tempo parece não ser capaz de curar. Aí, além das recordações, reencontra algumas das pessoas com quem viveu o pior pesadelo da sua vida.'],
            ['kenneth-lonergan', 'Manchester by the Sea', 'Drama', 2016, 137, '12+', '2026-12-04',
                'cartazes/manchester-by-the-sea.jpg', 'fundos/manchester-by-the-sea.jpg',
                'Após a morte súbita do irmão, Lee Chandler (Casey Affleck) regressa a Manchester-by-the-Sea, a pequena cidade do Massachusetts onde nasceu, para cuidar do sobrinho adolescente. Um drama premiado com os Óscares de melhor ator e melhor argumento original.'],
            ['steven-spielberg', 'O Dia da Revelação', 'Ficção científica', 2026, 145, '12+', '2026-12-04',
                'cartazes/o-dia-da-revelacao.jpg', 'fundos/o-dia-da-revelacao.jpg',
                'Um especialista em cibersegurança decide revelar ao mundo inteiro, contra forças muito poderosas, que os extraterrestres existem. Um filme original de Steven Spielberg, escrito por David Koepp.'],
            ['zach-cregger', 'Resident Evil', 'Terror', 2026, 93, '16+', '2026-11-18',
                'cartazes/1423191_pt.jpg', 'fundos/resident-evil.jpg',
                'Numa história totalmente nova, “Resident Evil” acompanha Bryan, um transportador de material médico que, sem querer, se vê lançado numa corrida pela sobrevivência, intensa e sem tréguas, durante uma noite fatídica e aterradora em que tudo à sua volta colapsa no caos.'],
        ];

        foreach ($filmes as [$realizador, $titulo, $genero, $ano, $duracao, $classificacao, $adicionado, $cartaz, $fundo, $sinopse]) {
            Filme::create([
                'realizador_id' => $realizadores[$realizador],
                'titulo' => $titulo,
                'genero' => $genero,
                'ano' => $ano,
                'duracao' => $duracao,
                'classificacao' => $classificacao,
                'sinopse' => $sinopse,
                'cartaz_url' => self::STORAGE . $cartaz,
                'fundo_url' => $fundo ? self::STORAGE . $fundo : null,
                'adicionado_em' => $adicionado,
            ]);
        }
    }
}
