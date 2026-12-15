<header class="navbar">
    <div class="container">
        <a href="{{ route('jogos.index') }}" class="brand">Jogos</a>
        <nav class="nav-links">
            <a href="{{ route('jogos.index') }}"
               class="{{ request()->routeIs('jogos.*') ? 'active' : '' }}">
                Jogos
            </a>
            <a href="{{ route('estudios.index') }}"
               class="{{ request()->routeIs('estudios.*') ? 'active' : '' }}">
                Estúdios
            </a>
        </nav>
    </div>
</header>