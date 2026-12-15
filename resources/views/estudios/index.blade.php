@extends('layouts.app')

@section('title', 'Estúdios')

@section('content')
    <div class="page-header">
        <h1>Estúdios</h1>
    </div>

    <div class="grid">
        {{-- Um cartão para cada estúdio. --}}
        @foreach ($estudios as $estudio)
            <x-card :titulo="$estudio->nome" :subtitulo="$estudio->pais">
                <x-badge :texto="$estudio->jogos_count . ' jogo(s)'" />
                <div style="margin-top: 1rem;">
                    <a href="{{ route('estudios.show', $estudio) }}" class="btn">Ver jogos do estúdio</a>
                </div>
            </x-card>
        @endforeach
    </div>
@endsection
