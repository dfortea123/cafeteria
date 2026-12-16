@extends('layouts.app')

@section('titulo', 'Editar bebida')

@section('contenido')
    <h1>Editar {{ $bebida->nombre }}</h1>
    <form action="{{ route('bebidas.update', $bebida) }}" method="POST">
        @csrf
        @method('PUT')
        @include('bebidas._form')
        <button type="submit">Actualizar</button>
    </form>
@endsection