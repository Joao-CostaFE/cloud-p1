@extends('layouts.app')

@section('title', $jogo->titulo)

@section('content')
    <div class="page-header">
        <h1>{{ $jogo->titulo }}</h1>
        <x-badge :texto="$jogo->plataforma" />
    </div>

    {{-- Dados principais do jogo. --}}
    <article class="card">
        <p>
            <strong>Estúdio:</strong>
            <a href="{{ route('estudios.show', $jogo->estudio) }}">{{ $jogo->estudio->nome }}</a>
        </p>
        <p><strong>Género:</strong> {{ $jogo->genero }}</p>
        <p><strong>Data de lançamento:</strong> {{ $jogo->data_lancamento->format('d/m/Y') }}</p>
        <p><strong>Preço:</strong> {{ number_format($jogo->preco, 2, ',', '.') }} €</p>
        <p><strong>Pontuação:</strong> {{ $jogo->pontuacao ? $jogo->pontuacao . ' / 100' : 'Sem pontuação' }}</p>

        <p>{{ $jogo->descricao }}</p>
    </article>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('jogos.index') }}" class="btn">Voltar aos jogos</a>
    </div>
@endsection
