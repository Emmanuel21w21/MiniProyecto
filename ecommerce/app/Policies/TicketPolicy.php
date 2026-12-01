
<?php

namespace App\Policies;

use App\Models\Usuario;
use App\Models\Venta;

class TicketPolicy
{
    public function view(Usuario $usuario, Venta $venta): bool
    {
        return $usuario->esAdministrador()
            || $usuario->esGerente()
            || (
                $usuario->esCliente()
                && $venta->cliente_id === $usuario->id
            );
    }
}
