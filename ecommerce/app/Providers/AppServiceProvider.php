
<?php

namespace App\Providers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
<<<<<<< HEAD
use App\Policies\TicketPolicy;
=======
use App\Models\Venta;
use App\Policies\CategoriaPolicy;
use App\Policies\ProductoPolicy;
use App\Policies\UsuarioPolicy;
use App\Policies\VentaPolicy;
>>>>>>> main
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
<<<<<<< HEAD
        Gate::define(
            'administrar-tienda',
            fn (Usuario $usuario): bool =>
                $usuario->esCliente() || $usuario->esAdministrador()
        );

        Gate::define(
            'administrar-usuarios',
            fn (Usuario $usuario): bool =>
                $usuario->esAdministrador()
        );

        Gate::define(
            'descargar-ticket',
            function (Usuario $usuario, \App\Models\Venta $venta): bool {
                return app(TicketPolicy::class)->view($usuario, $venta);
            }
        );
=======
        Gate::policy(Usuario::class, UsuarioPolicy::class);
        Gate::policy(Producto::class, ProductoPolicy::class);
        Gate::policy(Categoria::class, CategoriaPolicy::class);
        Gate::policy(Venta::class, VentaPolicy::class);
>>>>>>> main
    }
}
