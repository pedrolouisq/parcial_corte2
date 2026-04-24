<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #000;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('canciones.index') }}">
            <span class="text-primary">Neus</span>Records
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('canciones.index') ? 'active' : '' }}" href="{{ route('canciones.index') }}">Biblioteca</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('canciones.create') ? 'active' : '' }}" href="{{ route('canciones.create') }}">Registrar Canción</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
