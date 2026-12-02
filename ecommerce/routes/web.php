<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/quienes-somos', [PaginaController::class, 'quienesSomos'])->name('quienes-somos');
Route::get('/mision-vision', [PaginaController::class, 'misionVision'])->name('mision-vision');
Route::get('/ubicacion', [PaginaController::class, 'ubicacion'])->name('ubicacion');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'mostrarFormulario'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.enviar');
    Route::get('/login/codigo', [LoginController::class, 'mostrarFormularioCodigo'])->name('login.codigo');
    Route::post('/login/codigo', [LoginController::class, 'verificarCodigo'])
        ->middleware('throttle:5,1')
        ->name('login.codigo.verificar');
    Route::get('/registro', [RegisterController::class, 'mostrarFormulario'])->name('registro');
    Route::post('/registro', [RegisterController::class, 'registrar'])->name('registro.enviar');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'redirigir'])->name('dashboard');
    Route::get('/dashboard/cliente', [DashboardController::class, 'cliente'])->name('dashboard.cliente');
    Route::get('/dashboard/administrador', [DashboardController::class, 'administrador'])->name('dashboard.administrador');
    Route::get('/dashboard/gerente', [DashboardController::class, 'gerente'])->name('dashboard.gerente');

    Route::delete(
        '/productos/{producto}/imagenes/{imagen}',
        [ProductoController::class, 'destroyImagen']
    )->name('productos.imagenes.destroy');
    Route::get('/categorias/{categoria}/productos', [ProductoController::class, 'porCategoria'])
        ->name('categorias.productos');

    Route::resource('productos', ProductoController::class)->except('show');
    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::resource('ventas', VentaController::class)->except('show');
    Route::patch('/ventas/{venta}/validar', [VentaController::class, 'validar'])
        ->name('ventas.validar');
    Route::get('/ventas/{venta}/ticket', [TicketController::class, 'descargar'])
        ->middleware('can:descargar-ticket,venta')
        ->name('ventas.ticket');
    Route::resource('usuarios', UsuarioController::class)
        ->except('show')
        ->parameters(['usuarios' => 'usuario']);
});

require __DIR__.'/admin.php';
