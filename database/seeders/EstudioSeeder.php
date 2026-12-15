<?php

namespace Database\Seeders;

use App\Models\Estudio;
use Illuminate\Database\Seeder;

class EstudioSeeder extends Seeder
{
    public function run(): void
    {
        Estudio::create([
            'nome' => 'Naughty Dog',
            'pais' => 'Estados Unidos',
            'slug' => 'naughty-dog',
            'ano_fundacao' => 1984,
        ]);

        Estudio::create([
            'nome' => 'CD Projekt Red',
            'pais' => 'Polónia',
            'slug' => 'cd-projekt-red',
            'ano_fundacao' => 2002,
        ]);

        Estudio::create([
            'nome' => 'Nintendo EPD',
            'pais' => 'Japão',
            'slug' => 'nintendo-epd',
            'ano_fundacao' => 2015,
        ]);

        Estudio::create([
            'nome' => 'FromSoftware',
            'pais' => 'Japão',
            'slug' => 'fromsoftware',
            'ano_fundacao' => 1986,
        ]);

        Estudio::create([
            'nome' => 'Rockstar Games',
            'pais' => 'Estados Unidos',
            'slug' => 'rockstar-games',
            'ano_fundacao' => 1998,
        ]);
    }
}