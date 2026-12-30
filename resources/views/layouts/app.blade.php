<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Cafetería')</title>
</head>
<body>
    <nav><a href="{{ route('bebidas.index') }}">Bebidas</a></nav>

    @if (session('mensaje'))
        <p><strong>{{ session('mensaje') }}</strong></p>
    @endif

    @yield('contenido')
</body>
</html>