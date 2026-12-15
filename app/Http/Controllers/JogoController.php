<?php

namespace App\Http\Controllers;

use App\Models\Jogo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JogoController extends Controller
{
    public function index(Request $request): View
    {
        # 1. Le a plataforma que vem no URL (?plataforma=...)
        $plataforma = $request->query('plataforma');

        # 2. Vai buscar os jogos com o estudio e se houver plataforma filtra por ela
        $jogos = Jogo::with('estudio')
            ->when($plataforma, function ($query) use ($plataforma) {
                $query->where('plataforma', $plataforma);
            })
            ->orderBy('titulo')
            ->get();

        # 3. Vai buscar as plataformas todas sem repetir (para o filtro)
        $plataformas = Jogo::select('plataforma')
            ->distinct()
            ->orderBy('plataforma')
            ->pluck('plataforma');

        return view('jogos.index', compact('jogos', 'plataformas', 'plataforma'));
    }

    public function show(Jogo $jogo): View
    {
        $jogo->load('estudio');

        return view('jogos.show', compact('jogo'));
    }
}