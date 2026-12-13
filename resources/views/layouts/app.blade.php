<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#04050a">
    <title>@yield('titulo', 'Início') · {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="cosmos" aria-hidden="true"><i class="a1"></i><i class="a2"></i><i class="a3"></i></div>

    @include('partials.menu')

    <main>
        @yield('conteudo')
    </main>

    @include('partials.rodape')
</body>
</html>
