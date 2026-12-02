<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Services\DashboardStatisticsService;

class EstadisticasController extends Controller
{
    public function index(DashboardStatisticsService $estadisticas)
    {
        $this->authorize('viewDashboard', [Usuario::class, Usuario::ROL_ADMINISTRADOR]);

        return view('dashboards.estadisticas', $estadisticas->forAdministrator());
    }
}