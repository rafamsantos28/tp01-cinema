<header class="topo">
    <a class="logo" href="{{ route('inicio') }}">
        <img src="{{ asset('img/wordmark.webp') }}" alt="{{ config('app.name') }}" width="138" height="27">
    </a>
    <nav aria-label="Menu principal">
        <a href="{{ route('inicio') }}"
           @if (request()->routeIs('inicio')) aria-current="page" @endif>Início</a>
        <a href="{{ route('filmes.index') }}"
           @if (request()->routeIs('filmes.*')) aria-current="page" @endif>Filmes</a>
        <a href="{{ route('realizadores.index') }}"
           @if (request()->routeIs('realizadores.*')) aria-current="page" @endif>Realizadores</a>
    </nav>
</header>
