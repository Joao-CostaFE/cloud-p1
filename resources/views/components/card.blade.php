@props(['titulo', 'subtitulo' => null])

<article class="card">
    <div class="card-body">
        <h3>{{ $titulo }}</h3>
        @if ($subtitulo)
            <p class="card-subtitle">{{ $subtitulo }}</p>
        @endif
        <!-- Aqui ficam os links do cartão. -->
        <div class="card-footer">
            {{ $slot }}
        </div>
    </div>
</article>
