
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use App\Services\TicketService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class VentaController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Venta::class);

        $usuario = request()->user();

        $consulta = Venta::with([
            'producto',
            'cliente',
            'vendedor'
        ])->latest('fecha');

        if ($usuario->esCliente()) {
            $consulta->where('cliente_id', $usuario->id);
        }

        return view('ventas.index', [
            'ventas' => $consulta->paginate(15)
        ]);
    }

    public function create()
    {
        $this->authorize('create', Venta::class);

        return view('ventas.create', [
            'productos' => Producto::where('existencia', '>', 0)
                ->orderBy('nombre')
                ->get(),
        ]);
    }

    public function store(
        StoreVentaRequest $request,
        TicketService $ticketService
    ) {
        $this->authorize('create', Venta::class);

        $datos = $request->validated();

        $rutaTicket = null;

        if ($request->hasFile('ticket')) {
            $rutaTicket = $ticketService->guardar(
                $request->file('ticket')
            );
        }

        try {
            $venta = DB::transaction(function () use (
                $request,
                $datos,
                $rutaTicket
            ): Venta {
                $producto = Producto::query()
                    ->lockForUpdate()
                    ->findOrFail($datos['producto_id']);

                if ($producto->existencia < 1) {
                    throw ValidationException::withMessages([
                        'producto_id' => 'El producto ya no tiene existencias disponibles.',
                    ]);
                }

                $producto->decrement('existencia');

                return Venta::create([
                    'producto_id' => $producto->id,
                    'vendedor_id' => $producto->usuario_id,
                    'cliente_id' => $request->user()->id,
                    'fecha' => $datos['fecha'],
                    'total' => $producto->precio,
                    'ticket_path' => $rutaTicket,
                ]);
            });
        } catch (Throwable $error) {
            $ticketService->eliminar($rutaTicket);
            throw $error;
        }

        Log::channel('ventas')->info('Venta creada', [
            'venta_id' => $venta->id,
            'producto_id' => $venta->producto_id,
            'vendedor_id' => $venta->vendedor_id,
            'cliente_id' => $venta->cliente_id,
            'total' => $venta->total,
            'ip' => $request->ip(),
        ]);

        return redirect()
            ->route('ventas.index')
            ->with('exito', 'Compra realizada correctamente.');
    }

    public function edit(Venta $venta)
    {
        $this->authorize('update', $venta);

        return view('ventas.edit', [
            'venta' => $venta,
            'productos' => Producto::orderBy('nombre')->get(),
            'usuarios' => Usuario::orderBy('nombre')->get(),
        ]);
    }

    public function update(
        UpdateVentaRequest $request,
        Venta $venta
    ) {
        $this->authorize('update', $venta);

        $datos = $request->validated();

        DB::transaction(function () use ($datos, $venta): void {
            $actual = Producto::query()
                ->lockForUpdate()
                ->findOrFail($venta->producto_id);

            $nuevo = Producto::query()
                ->lockForUpdate()
                ->findOrFail($datos['producto_id']);

            if ($actual->isNot($nuevo)) {
                if ($nuevo->existencia < 1) {
                    throw ValidationException::withMessages([
                        'producto_id' => 'El producto nuevo no tiene existencias disponibles.',
                    ]);
                }

                $actual->increment('existencia');
                $nuevo->decrement('existencia');
            }

            $venta->update($datos + [
                'vendedor_id' => $nuevo->usuario_id
            ]);
        });

        return redirect()
            ->route('ventas.index')
            ->with('exito', 'Venta actualizada correctamente.');
    }

    public function destroy(
        Venta $venta,
        TicketService $ticketService
    ) {
        $this->authorize('delete', $venta);

        $rutaTicket = $venta->ticket_path;

        DB::transaction(function () use ($venta): void {
            Producto::query()
                ->whereKey($venta->producto_id)
                ->lockForUpdate()
                ->firstOrFail()
                ->increment('existencia');

            $venta->delete();
        });

        $ticketService->eliminar($rutaTicket);

        return redirect()
            ->route('ventas.index')
            ->with('exito', 'Venta eliminada y existencia restaurada.');
    }
}
