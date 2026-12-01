
<?php

namespace App\Policies;

use App\Models\Categoria;
use App\Models\Usuario;

class CategoriaPolicy
{
    public function viewAny(Usuario $usuario): bool
    {
        return true;
    }

    public function create(Usuario $usuario): bool
    {
        return $usuario->esCliente() || $usuario->esAdministrador();
    }

    public function update(Usuario $usuario, Categoria $categoria): bool
    {
        return $usuario->esCliente() || $usuario->esAdministrador();
    }

    public function delete(Usuario $usuario, Categoria $categoria): bool
    {
        return $usuario->esCliente() || $usuario->esAdministrador();
    }
}
