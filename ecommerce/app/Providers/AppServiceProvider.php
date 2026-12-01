
<?php

namespace App\Providers;

use App\Models\Usuario;
use App\Policies\TicketPolicy;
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
    }
}
