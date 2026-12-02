@extends('layouts.app')

@section('titulo', 'Panel del administrador')

@section('contenido')
    <header class="page-heading dashboard-heading">
        <span class="eyebrow">Administración general</span>
        <h1>Hola, {{ auth()->user()->nombre }}</h1>
        <p class="mb-0">Control de usuarios, catálogo y ventas.</p>
    </header>
    @include('dashboards._estadisticas')

    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ route('usuarios.index') }}">Administrar usuarios</a>
        <a class="btn btn-outline-primary" href="{{ route('productos.index') }}">Administrar productos</a>
        <a class="btn btn-outline-primary" href="{{ route('categorias.index') }}">Administrar categorías</a>
        <a class="btn btn-outline-primary" href="{{ route('ventas.index') }}">Consultar ventas</a>
        <a class="btn btn-outline-primary" href="{{ route('admin.estadisticas') }}">Ver estadísticas</a>
    </div>
@endsection
