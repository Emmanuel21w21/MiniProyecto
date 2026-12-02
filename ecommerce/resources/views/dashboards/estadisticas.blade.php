@extends('layouts.app')

@section('titulo', 'Estadísticas')

@section('contenido')
    <header class="page-heading dashboard-heading">
        <span class="eyebrow">Administración general</span>
        <h1>Estadísticas</h1>
        <p class="mb-0">Resumen de usuarios, productos y ventas.</p>
    </header>
    @include('dashboards._estadisticas')
@endsection