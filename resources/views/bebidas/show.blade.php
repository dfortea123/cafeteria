@extends('layouts.app')

@section('titulo', $bebida->nombre)

@section('contenido')
    <h1>{{ $bebida->nombre }}</h1>
    <p>Categoría: {{ $bebida->categoria }}</p>
    <p>Precio: {{ number_format($bebida->precio, 2, ',', '.') }} €</p>
    <p>Tamaño: {{ $bebida->tamano_ml }} ml</p>
    <p>Disponible: {{ $bebida->disponible ? 'Sí' : 'No' }}</p>
    <a href="{{ route('bebidas.index') }}">Volver</a>
@endsection