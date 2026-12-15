@extends('layouts.app')

@section('title', 'Catálogo de Videojogos')

@section('content')
    <div class="page-header">
        <h1>Videojogos</h1>

        <form method="GET" action="{{ route('jogos.index') }}" class="filter-bar">
            <select name="plataforma">
                <option value="">Todas as plataformas</option>
                @foreach ($plataformas as $plat)
                    <option value="{{ $plat }}" {{ $plataforma === $plat ? 'selected' : '' }}>
                        {{ $plat }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filtrar</button>
            @if ($plataforma)
                <a href="{{ route('jogos.index') }}" class="btn">Limpar</a>
            @endif
        </form>
    </div>

    @if ($jogos->isEmpty())
        <p>Nenhum jogo encontrado para esta plataforma.</p>
    @else
        <div class="grid">
            @foreach ($jogos as $jogo)
                <x-card :titulo="$jogo->titulo" :subtitulo="$jogo->estudio->nome">
                    <x-badge :texto="$jogo->plataforma" />
                    <div style="margin-top: 1rem;">
                        <a href="{{ route('jogos.show', $jogo) }}" class="btn">Ver detalhes</a>
                    </div>
                </x-card>
            @endforeach
        </div>
    @endif
@endsection