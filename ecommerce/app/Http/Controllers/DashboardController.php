<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Services\DashboardStatisticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirige a cada usuario a su dashboard según el rol.
     */
    public function redirigir(Request $request)
    {
        return redirect()->route($request->user()->rutaDashboard());
    }

    public function cliente()
    {
        $this->authorize('viewDashboard', [Usuario::class, Usuario::ROL_CLIENTE]);

        return view('dashboards.cliente');
    }

    public function administrador(DashboardStatisticsService $estadisticas)
    {
        $this->authorize('viewDashboard', [Usuario::class, Usuario::ROL_ADMINISTRADOR]);

        return view('dashboards.administrador', $estadisticas->forAdministrator());
    }

    public function gerente()
    {
        $this->authorize('viewDashboard', [Usuario::class, Usuario::ROL_GERENTE]);

        return view('dashboards.gerente', [
            'totalUsuarios' => Usuario::count(),
            'totalClientes' => Usuario::where('rol', Usuario::ROL_CLIENTE)->count(),
            'totalAdministradores' => Usuario::where('rol', Usuario::ROL_ADMINISTRADOR)->count(),
            'totalGerentes' => Usuario::where('rol', Usuario::ROL_GERENTE)->count(),
        ]);
    }
}
