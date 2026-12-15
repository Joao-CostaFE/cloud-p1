<?php

namespace App\Http\Controllers;

use App\Models\Estudio;
use Illuminate\View\View;

class EstudioController extends Controller
{
    //funcao que retorna todos os estudios com a auantidade de jogos de cada.
    public function index():view{
        
        $estudios = Estudio::withcount('jogos')->orderBy('nome')->get();
        return view('estudios.index', ['estudios'=>$estudios]); 
    }

    public function show(Estudio $estudio): View
    {
        $estudio->load('jogos');

        return view ('estudios.show', compact ('estudio'));
    }
}
