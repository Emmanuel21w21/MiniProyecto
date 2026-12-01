
<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function descargar(Venta $venta)
    {
        $this->authorize('descargar-ticket', $venta);

        if (!$venta->ticket_path) {
            abort(404, 'Esta venta no tiene un ticket registrado.');
        }

        $disco = Storage::disk('private');

        if (!$disco->exists($venta->ticket_path)) {
            abort(404, 'El archivo del ticket no existe.');
        }

        return $disco->download(
            $venta->ticket_path,
            'ticket-venta-' . $venta->id
        );
    }
}
