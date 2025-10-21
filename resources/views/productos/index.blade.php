@extends('layouts.app')

@section('title', 'Lista de Productos')

@section('content')
<h2>Productos</h2>
<ul>
    @foreach($productos as $producto)
        <li>
            <a href="{{ route('productos.show', $producto->id) }}">
                {{ $producto->nombre }}<br>
                <small>{{ $producto->precio }} €</small>
            </a>
        </li>
    @endforeach
</ul>
@endsection
