
@extends('layouts.app')

@section('titulo', 'Ventas')

@section('contenido')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <header class="page-heading mb-0">
<<<<<<< HEAD
            <span class="eyebrow">
                {{ auth()->user()->esCliente() ? 'Tu historial' : 'Operaciones' }}
            </span>

            <h1 class="mb-0">
                {{ auth()->user()->esCliente() ? 'Mis compras' : 'Ventas' }}
            </h1>
=======
            @can('viewAll', \App\Models\Venta::class)
                <span class="eyebrow">Operaciones</span>
                <h1 class="mb-0">Ventas</h1>
            @else
                <span class="eyebrow">Tu historial</span>
                <h1 class="mb-0">Mis compras</h1>
            @endcan
>>>>>>> main
        </header>

        @can('create', \App\Models\Venta::class)
            <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                Comprar producto
            </a>
        @endcan
    </div>
<<<<<<< HEAD

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>

                        @unless(auth()->user()->esCliente())
                            <th>Cliente</th>
                        @endunless

                        <th>Vendedor</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Ticket</th>

                        @unless(auth()->user()->esCliente())
                            <th>Acciones</th>
                        @endunless
                    </tr>
                </thead>

                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td>{{ $venta->id }}</td>

                            <td>{{ $venta->producto->nombre }}</td>

                            @unless(auth()->user()->esCliente())
                                <td>
                                    {{ $venta->cliente->nombre }}
                                    {{ $venta->cliente->apellidos }}
                                </td>
                            @endunless

                            <td>
                                {{ $venta->vendedor->nombre }}
                                {{ $venta->vendedor->apellidos }}
                            </td>

                            <td>{{ $venta->fecha->format('d/m/Y') }}</td>

                            <td>
                                ${{ number_format((float) $venta->total, 2) }}
                            </td>

                            <td>
                                @if($venta->ticket_path)
                                    @can('descargar-ticket', $venta)
                                        <a
                                            href="{{ route('ventas.ticket', $venta) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Descargar ticket
                                        </a>
                                    @endcan
                                @else
                                    <span class="text-muted">Sin ticket</span>
                                @endif
                            </td>

                            @unless(auth()->user()->esCliente())
                                <td>
                                    @can('update', $venta)
                                        <a
                                            href="{{ route('ventas.edit', $venta) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('ventas.destroy', $venta) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('¿Eliminar la venta?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            @endunless
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="{{ auth()->user()->esCliente() ? 7 : 8 }}"
                                class="text-center"
                            >
                                {{ auth()->user()->esCliente()
                                    ? 'Aún no has realizado compras.'
                                    : 'No hay ventas registradas.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $ventas->links('pagination::bootstrap-5') }}
    </div>
@endsection
=======
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Producto</th>
                @can('viewAll', \App\Models\Venta::class)<th>Cliente</th>@endcan
                <th>Vendedor</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Estado</th>
                @can('viewAll', \App\Models\Venta::class)<th>Acciones</th>@endcan
            </tr>
        </thead>
        <tbody>
        @forelse($ventas as $venta)
            <tr>
                <td>{{ $venta->id }}</td><td>{{ $venta->producto->nombre }}</td>
                @can('viewAll', \App\Models\Venta::class)<td>{{ $venta->cliente->nombre }} {{ $venta->cliente->apellidos }}</td>@endcan
                <td>{{ $venta->vendedor->nombre }} {{ $venta->vendedor->apellidos }}</td>
                <td>{{ $venta->fecha->format('d/m/Y') }}</td><td>${{ number_format((float) $venta->total, 2) }}</td>
                <td><span class="badge {{ $venta->estado === 'validada' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($venta->estado) }}</span></td>
                @can('viewAll', \App\Models\Venta::class)
                    <td>
                        @can('update', $venta)
                            <a href="{{ route('ventas.edit', $venta) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            <form method="POST" action="{{ route('ventas.destroy', $venta) }}" class="d-inline" onsubmit="return confirm('&iquest;Eliminar la venta?')">
                                @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        @endcan
                        @can('validar', $venta)
                            <form method="POST" action="{{ route('ventas.validar', $venta) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Validar</button></form>
                        @endcan
                    </td>
                @endcan
            </tr>
        @empty
            @can('viewAll', \App\Models\Venta::class)
                <tr><td colspan="8" class="text-center">No hay ventas registradas.</td></tr>
            @else
                <tr><td colspan="6" class="text-center">A&uacute;n no has realizado compras.</td></tr>
            @endcan
        @endforelse
        </tbody></table></div></div>
    <div class="mt-3">{{ $ventas->links('pagination::bootstrap-5') }}</div>
@endsection
>>>>>>> main
