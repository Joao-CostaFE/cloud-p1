@extends('layouts.app')

@section('title', $estudio->nome)

@section('content')
    <div class="page-header">
        <h1>{{ $estudio->nome }}</h1>
        <x-badge :texto="$estudio->jogos->count() . ' jogo(s)'" />
    </div>

    <p>
        <strong>País:</strong> {{ $estudio->pais }}
        @if ($estudio->ano_fundacao)
            · <strong>Fundado em:</strong> {{ $estudio->ano_fundacao }}
        @endif
    </p>

    {{-- Mostra os jogos deste estúdio. --}}
    @if ($estudio->jogos->isEmpty())
        <p>Este estúdio ainda não tem jogos registados.</p>
    @else
        <div class="grid">
            @foreach ($estudio->jogos as $jogo)
                <x-card :titulo="$jogo->titulo" :subtitulo="$jogo->genero">
                    <x-badge :texto="$jogo->plataforma" />
                    <div style="margin-top: 1rem;">
                        <a href="{{ route('jogos.show', $jogo) }}" class="btn">Ver detalhes</a>
                    </div>
                </x-card>
            @endforeach
        </div>
    @endif

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('estudios.index') }}" class="btn">Voltar aos estúdios</a>
    </div>
@endsection
