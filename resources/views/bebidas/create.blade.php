@extends('layouts.app')

@section('titulo', 'Nueva bebida')

@section('contenido')
    <h1>Nueva bebida</h1>
    <form action="{{ route('bebidas.store') }}" method="POST">
        @csrf
        @include('bebidas._form')
        <button type="submit">Guardar</button>
    </form>
@endsection