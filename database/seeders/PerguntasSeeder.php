<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pergunta;

class PerguntasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pergunta::create([
            'texto' => 'Em que ano o Sport Club Corinthians Paulista foi fundado?',
            'opcao_a' => '1908',
            'opcao_b' => '1910',
            'opcao_c' => '1912',
            'opcao_d' => '1914',
            'resposta_correta' => 'B',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual é o apelido mais conhecido do Corinthians?',
            'opcao_a' => 'Peixe',
            'opcao_b' => 'Verdão',
            'opcao_c' => 'Timão',
            'opcao_d' => 'Galo',
            'resposta_correta' => 'C',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Quem foi o autor do gol do título mundial do Corinthians em 2012?',
            'opcao_a' => 'Paolo Guerrero',
            'opcao_b' => 'Emerson Sheik',
            'opcao_c' => 'Danilo',
            'opcao_d' => 'Paulinho',
            'resposta_correta' => 'A',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Contra qual time o Corinthians conquistou o Mundial de Clubes da FIFA em 2012?',
            'opcao_a' => 'Chelsea',
            'opcao_b' => 'Liverpool',
            'opcao_c' => 'Barcelona',
            'opcao_d' => 'Real Madrid',
            'resposta_correta' => 'A',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Quem era o técnico do Corinthians na conquista da Libertadores de 2012?',
            'opcao_a' => 'Tite',
            'opcao_b' => 'Mano Menezes',
            'opcao_c' => 'Luxemburgo',
            'opcao_d' => 'Fábio Carille',
            'resposta_correta' => 'A',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual estádio é a atual casa do Corinthians?',
            'opcao_a' => 'Morumbi',
            'opcao_b' => 'Neo Química Arena',
            'opcao_c' => 'Pacaembu',
            'opcao_d' => 'Arena Barueri',
            'resposta_correta' => 'B',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Quantas vezes o Corinthians venceu o Campeonato Brasileiro até 2023?',
            'opcao_a' => '5',
            'opcao_b' => '6',
            'opcao_c' => '7',
            'opcao_d' => '8',
            'resposta_correta' => 'D',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em que ano o Corinthians conquistou a sua primeira Libertadores?',
            'opcao_a' => '2000',
            'opcao_b' => '2010',
            'opcao_c' => '2012',
            'opcao_d' => '2014',
            'resposta_correta' => 'C',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Quem marcou os dois gols da final da Libertadores de 2012 contra o Boca Juniors?',
            'opcao_a' => 'Paolo Guerrero',
            'opcao_b' => 'Emerson Sheik',
            'opcao_c' => 'Romarinho',
            'opcao_d' => 'Danilo',
            'resposta_correta' => 'B',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Quem é o maior artilheiro da história do Corinthians?',
            'opcao_a' => 'Marcelinho Carioca',
            'opcao_b' => 'Cláudio Christóvam de Pinho',
            'opcao_c' => 'Sócrates',
            'opcao_d' => 'Baltazar',
            'resposta_correta' => 'B',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual desses jogadores foi um dos ídolos da “Democracia Corinthiana”?',
            'opcao_a' => 'Rivelino',
            'opcao_b' => 'Sócrates',
            'opcao_c' => 'Cássio',
            'opcao_d' => 'Tevez',
            'resposta_correta' => 'B',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Em que ano o Corinthians conquistou seu primeiro Campeonato Brasileiro?',
            'opcao_a' => '1988',
            'opcao_b' => '1990',
            'opcao_c' => '1998',
            'opcao_d' => '1999',
            'resposta_correta' => 'B',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Quem foi o goleiro titular do Corinthians nas conquistas da Libertadores e do Mundial de 2012?',
            'opcao_a' => 'Cássio',
            'opcao_b' => 'Dida',
            'opcao_c' => 'Ronaldo Giovanelli',
            'opcao_d' => 'Walter',
            'resposta_correta' => 'A',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual foi o adversário do Corinthians na final do Mundial de Clubes de 2000?',
            'opcao_a' => 'Real Madrid',
            'opcao_b' => 'Vasco da Gama',
            'opcao_c' => 'Manchester United',
            'opcao_d' => 'Palmeiras',
            'resposta_correta' => 'B',
            'imagem' => null,
            'pontos' => 1,
        ]);

        Pergunta::create([
            'texto' => 'Qual desses jogadores argentinos teve grande destaque no Corinthians entre 2005 e 2006?',
            'opcao_a' => 'Carlitos Tevez',
            'opcao_b' => 'Riquelme',
            'opcao_c' => 'Messi',
            'opcao_d' => 'Di María',
            'resposta_correta' => 'A',
            'imagem' => null,
            'pontos' => 1,
        ]);
    }
}

