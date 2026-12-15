<?php

namespace Database\Seeders;

use App\Models\Jogo;
use Illuminate\Database\Seeder;

class JogoSeeder extends Seeder
{
    public function run(): void
    {
        Jogo::create([
            'estudio_id' => 1,
            'titulo' => 'The Last of Us Part II',
            'plataforma' => 'PS5',
            'genero' => 'Ação e Aventura',
            'data_lancamento' => '2020-06-19',
            'preco' => 49.99,
            'pontuacao' => 93,
            'descricao' => 'Cinco anos após a viagem perigosa pelos Estados Unidos pós-pandémicos, Ellie e Joel estabelecem-se em Jackson, Wyoming.',
        ]);

        Jogo::create([
            'estudio_id' => 1,
            'titulo' => 'Uncharted 4: A Thief\'s End',
            'plataforma' => 'PC',
            'genero' => 'Ação e Aventura',
            'data_lancamento' => '2016-05-10',
            'preco' => 39.99,
            'pontuacao' => 93,
            'descricao' => 'Nathan Drake regressa ao mundo dos ladrões numa aventura global em busca de um tesouro pirata perdido.',
        ]);

        Jogo::create([
            'estudio_id' => 2,
            'titulo' => 'The Witcher 3: Wild Hunt',
            'plataforma' => 'PC',
            'genero' => 'RPG',
            'data_lancamento' => '2015-05-19',
            'preco' => 29.99,
            'pontuacao' => 92,
            'descricao' => 'Geralt de Rívia procura a sua filha adotiva num mundo aberto repleto de monstros e decisões morais.',
        ]);

        Jogo::create([
            'estudio_id' => 2,
            'titulo' => 'Cyberpunk 2077',
            'plataforma' => 'Xbox Series X',
            'genero' => 'RPG',
            'data_lancamento' => '2020-12-10',
            'preco' => 59.99,
            'pontuacao' => 86,
            'descricao' => 'História de ação e aventura em mundo aberto passada em Night City, uma megalópole obcecada pelo poder e modificações corporais.',
        ]);

        Jogo::create([
            'estudio_id' => 3,
            'titulo' => 'The Legend of Zelda: Tears of the Kingdom',
            'plataforma' => 'Nintendo Switch',
            'genero' => 'Ação e Aventura',
            'data_lancamento' => '2023-05-12',
            'preco' => 69.99,
            'pontuacao' => 96,
            'descricao' => 'Link explora os céus e as profundezas de Hyrule com novas habilidades de construção e fusão.',
        ]);

        Jogo::create([
            'estudio_id' => 3,
            'titulo' => 'Super Mario Odyssey',
            'plataforma' => 'Nintendo Switch',
            'genero' => 'Plataformas',
            'data_lancamento' => '2017-10-27',
            'preco' => 59.99,
            'pontuacao' => 97,
            'descricao' => 'Mario viaja por vários reinos a bordo da nave Odyssey acompanhado pelo chapéu mágico Cappy.',
        ]);

        Jogo::create([
            'estudio_id' => 3,
            'titulo' => 'Mario Kart 8 Deluxe',
            'plataforma' => 'Nintendo Switch',
            'genero' => 'Corridas',
            'data_lancamento' => '2017-04-28',
            'preco' => 59.99,
            'pontuacao' => 92,
            'descricao' => 'Corridas frenéticas com personagens do universo Nintendo em pistas antigravidade.',
        ]);

        Jogo::create([
            'estudio_id' => 4,
            'titulo' => 'Elden Ring',
            'plataforma' => 'PC',
            'genero' => 'Action RPG',
            'data_lancamento' => '2022-02-25',
            'preco' => 59.99,
            'pontuacao' => 96,
            'descricao' => 'Um RPG de fantasia sombria em mundo aberto criado por Hidetaka Miyazaki e George R. R. Martin.',
        ]);

        Jogo::create([
            'estudio_id' => 4,
            'titulo' => 'Sekiro: Shadows Die Twice',
            'plataforma' => 'PS5',
            'genero' => 'Ação e Aventura',
            'data_lancamento' => '2019-03-22',
            'preco' => 49.99,
            'pontuacao' => 90,
            'descricao' => 'No Japão do período Sengoku, um guerreiro shinobi procura vingar-se e resgatar o seu jovem senhor.',
        ]);

        Jogo::create([
            'estudio_id' => 4,
            'titulo' => 'Armored Core VI: Fires of Rubicon',
            'plataforma' => 'Xbox Series X',
            'genero' => 'Ação',
            'data_lancamento' => '2023-08-25',
            'preco' => 59.99,
            'pontuacao' => 86,
            'descricao' => 'Combates intensos de mechas personalizáveis num planeta remoto disputado por corporações.',
        ]);

        Jogo::create([
            'estudio_id' => 5,
            'titulo' => 'Grand Theft Auto VI',
            'plataforma' => 'PS5',
            'genero' => 'Ação e Aventura',
            'data_lancamento' => '2026-11-19',
            'preco' => 79.99,
            'pontuacao' => 98,
            'descricao' => 'Regresso ao estado de Leonida e às ruas de Vice City numa história protagonizada por Lucia e Jason.',
        ]);

        Jogo::create([
            'estudio_id' => 5,
            'titulo' => 'Grand Theft Auto VI',
            'plataforma' => 'Xbox Series X',
            'genero' => 'Ação e Aventura',
            'data_lancamento' => '2026-11-19',
            'preco' => 79.99,
            'pontuacao' => 98,
            'descricao' => 'Regresso ao estado de Leonida e às ruas de Vice City numa história protagonizada por Lucia e Jason.',
        ]);
    }
}