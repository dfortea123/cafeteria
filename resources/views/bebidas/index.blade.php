@extends('layouts.app')

@section('titulo', 'Bebidas')

@section('contenido')
    <h1>Bebidas</h1>
    <a href="{{ route('bebidas.create') }}">Nueva bebida</a>

    <table border="1" cellpadding="6">
        <tr>
            <th>Nombre</th><th>Categoría</th><th>Precio</th><th>Disponible</th><th></th>
        </tr>

        @forelse ($bebidas as $bebida)
            <tr>
                <td>{{ $bebida->nombre }}</td>
                <td>{{ $bebida->categoria }}</td>
                <td>{{ number_format($bebida->precio, 2, ',', '.') }} €</td>
                <td>{{ $bebida->disponible ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('bebidas.show', $bebida) }}">Ver</a>
                    <a href="{{ route('bebidas.edit', $bebida) }}">Editar</a>
                    <form action="{{ route('bebidas.destroy', $bebida) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Borrar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay bebidas.</td></tr>
        @endforelse
    </table>
@endsection