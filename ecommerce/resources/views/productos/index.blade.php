
@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')

    <div class="d-flex justify-content-between align-items-end mb-4">
        <header class="page-heading mb-0">
            <span class="eyebrow">Catálogo</span>

            <h1 class="mb-0">
                {{ $categoriaSeleccionada ? 'Categoría: '.$categoriaSeleccionada->nombre : 'Productos' }}
            </h1>

            @if($categoriaSeleccionada)
                <a href="{{ route('productos.index') }}" class="btn btn-link px-0">
                    Ver todos los productos
                </a>
            @endif
        </header>

        @can('create', \App\Models\Producto::class)
            <a href="{{ route('productos.create') }}" class="btn btn-primary">
                + Nuevo producto
            </a>
        @endcan
    </div>

    <div class="row g-3">

        @forelse($productos as $producto)

            <div class="col-md-6 col-lg-4">
                <article class="card h-100">
                    <div class="card-body">

                        {{-- Imagen principal --}}
                        @if($producto->imagen_path)
                            <img
                                src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($producto->imagen_path) }}"
                                alt="Imagen de {{ $producto->nombre }}"
                                class="img-fluid rounded mb-3"
                                style="width: 100%; height: 220px; object-fit: contain;"
                            >
                        @endif

                        {{-- Imágenes adicionales --}}
                        @if($producto->imagenes->count() > 0)
                            <div class="row g-2 mb-3">
                                @foreach($producto->imagenes as $imagen)
                                    <div class="col-4">
                                        <img
                                            src="{{ Illuminate\Support\Facades\Storage::disk('public')->url($imagen->imagen_path) }}"
                                            alt="Fotografía de {{ $producto->nombre }}"
                                            class="img-fluid rounded border"
                                            style="width: 100%; height: 90px; object-fit: contain;"
                                        >
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <h2 class="h5">{{ $producto->nombre }}</h2>

                        <p>{{ $producto->descripcion }}</p>

                        <p class="mb-1">
                            <strong>
                                ${{ number_format((float) $producto->precio, 2) }}
                            </strong>
                        </p>

                        <p class="text-muted">
                            Existencia: {{ $producto->existencia }}
                            · Vendedor: {{ $producto->usuario->nombre }}
                        </p>

                        {{-- Categorías --}}
                        <div class="mb-3">
                            @foreach($producto->categorias as $categoria)
                                <a
                                    href="{{ route('categorias.productos', $categoria) }}"
                                    class="badge text-bg-secondary text-decoration-none"
                                >
                                    {{ $categoria->nombre }}
                                </a>
                            @endforeach
                        </div>
<<<<<<< HEAD

                        {{-- Comprar --}}
                        @if(auth()->user()->esCliente() && $producto->existencia > 0)
=======
                        @can('purchase', $producto)
>>>>>>> main
                            <form method="POST" action="{{ route('ventas.store') }}">
                                @csrf

                                <input
                                    type="hidden"
                                    name="producto_id"
                                    value="{{ $producto->id }}"
                                >

                                <input
                                    type="hidden"
                                    name="fecha"
                                    value="{{ now()->toDateString() }}"
                                >

                                <button class="btn btn-primary" type="submit">
                                    Comprar
                                </button>
                            </form>
<<<<<<< HEAD
                        @elseif($producto->existencia < 1)
                            <span class="badge text-bg-secondary">
                                Agotado
                            </span>
=======
                        @endcan
                        @if($producto->existencia < 1)
                            <span class="badge text-bg-secondary">Agotado</span>
>>>>>>> main
                        @endif

                        {{-- Editar --}}
                        @can('update', $producto)
                            <a
                                href="{{ route('productos.edit', $producto) }}"
                                class="btn btn-outline-primary btn-sm"
                            >
                                Editar
                            </a>
                        @endcan

                        {{-- Eliminar --}}
                        @can('delete', $producto)
                            <form
                                method="POST"
                                action="{{ route('productos.destroy', $producto) }}"
                                class="d-inline"
                                onsubmit="return confirm('¿Eliminar este producto?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-outline-danger btn-sm" type="submit">
                                    Eliminar
                                </button>
                            </form>
                        @endcan

                    </div>
                </article>
            </div>

        @empty
            <p class="text-muted">
                Aún no hay productos disponibles.
            </p>
        @endforelse

    </div>

    <div class="mt-3">
        {{ $productos->links('pagination::bootstrap-5') }}
    </div>

@endsection
