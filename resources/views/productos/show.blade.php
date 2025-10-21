@extends('layouts.app')

@section('title', $producto->nombre)

@section('content')
<div class="product-detail">
    <h2>{{ $producto->nombre }}</h2>
    <p>{{ $producto->descripcion }}</p>
    <p>Precio: {{ $producto->precio }} €</p>
    <p>Stock: {{ $producto->stock }}</p>
    <a href="{{ route('productos.index') }}">Volver al listado</a>
</div>
@endsection
