<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;

class DashboardStatisticsService
{
    public function forAdministrator(): array
    {
        $categorias = Categoria::withCount('productos')
            ->with('productos.ventas.cliente')
            ->orderBy('nombre')
            ->get();

        $porCategoria = $categorias->map(function (Categoria $categoria): array {
            $compras = $categoria->productos->flatMap->ventas;
            $compradorFrecuente = $compras
                ->groupBy('cliente_id')
                ->sortByDesc(fn ($grupo) => $grupo->count())
                ->first();

            return [
                'categoria' => $categoria->nombre,
                'productos' => $categoria->productos_count,
                'comprador' => $compradorFrecuente?->first()->cliente,
                'compras' => $compradorFrecuente?->count() ?? 0,
            ];
        });

        return [
            'totalUsuarios' => Usuario::count(),
            'totalVendedores' => Usuario::has('productos')->count(),
            'totalCompradores' => Usuario::has('ventasComoCliente')->count(),
            'totalProductos' => Producto::count(),
            'totalVentas' => Venta::count(),
            'productoMasVendido' => Producto::withCount('ventas')
                ->orderByDesc('ventas_count')
                ->first(),
            'porCategoria' => $porCategoria,
        ];
    }
}
