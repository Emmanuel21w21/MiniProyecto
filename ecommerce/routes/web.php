
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
<<<<<<< HEAD
use App\Http\Controllers\TicketController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Usuario;
=======
>>>>>>> main
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/

Route::get('/', [PaginaController::class, 'inicio'])
    ->name('inicio');

Route::get('/quienes-somos', [PaginaController::class, 'quienesSomos'])
    ->name('quienes-somos');

Route::get('/mision-vision', [PaginaController::class, 'misionVision'])
    ->name('mision-vision');

Route::get('/ubicacion', [PaginaController::class, 'ubicacion'])
    ->name('ubicacion');

Route::get('/contacto', [PaginaController::class, 'contacto'])
    ->name('contacto');

/*
|--------------------------------------------------------------------------
| Solo invitados
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'mostrarFormulario'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.enviar');
    Route::get('/login/codigo', [LoginController::class, 'mostrarFormularioCodigo'])
        ->name('login.codigo');
    Route::post('/login/codigo', [LoginController::class, 'verificarCodigo'])
        ->middleware('throttle:5,1')
        ->name('login.codigo.verificar');

    Route::get('/registro', [RegisterController::class, 'mostrarFormulario'])
        ->name('registro');

    Route::post('/registro', [RegisterController::class, 'registrar'])
        ->name('registro.enviar');

});

/*
|--------------------------------------------------------------------------
| Usuarios autenticados
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'redirigir'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Paneles según el rol
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard/cliente', [DashboardController::class, 'cliente'])
<<<<<<< HEAD
        ->middleware(RoleMiddleware::class . ':' . Usuario::ROL_CLIENTE)
=======
>>>>>>> main
        ->name('dashboard.cliente');
    Route::get('/dashboard/administrador', [DashboardController::class, 'administrador'])
<<<<<<< HEAD
        ->middleware(RoleMiddleware::class . ':' . Usuario::ROL_ADMINISTRADOR)
=======
>>>>>>> main
        ->name('dashboard.administrador');

    Route::get('/dashboard/gerente', [DashboardController::class, 'gerente'])
<<<<<<< HEAD
        ->middleware(RoleMiddleware::class . ':' . Usuario::ROL_GERENTE)
=======
>>>>>>> main
        ->name('dashboard.gerente');

    /*
    |--------------------------------------------------------------------------
    | Productos
    |--------------------------------------------------------------------------
    */

    Route::get('/productos', [ProductoController::class, 'index'])
        ->name('productos.index');

    Route::delete(
        '/productos/{producto}/imagenes/{imagen}',
        [ProductoController::class, 'destroyImagen']
    )->name('productos.imagenes.destroy');

    Route::get('/categorias/{categoria}/productos', [ProductoController::class, 'porCategoria'])
        ->name('categorias.productos');
<<<<<<< HEAD

    /*
    |--------------------------------------------------------------------------
    | Categorías
    |--------------------------------------------------------------------------
    */

    Route::get('/categorias', [CategoriaController::class, 'index'])
        ->name('categorias.index');

    /*
    |--------------------------------------------------------------------------
    | Ventas y tickets privados
    |--------------------------------------------------------------------------
    */

    Route::resource('ventas', VentaController::class)
        ->except('show');

    Route::get(
        '/ventas/{venta}/ticket',
        [TicketController::class, 'descargar']
    )
        ->middleware('can:descargar-ticket,venta')
        ->name('ventas.ticket');

    /*
    |--------------------------------------------------------------------------
    | Usuarios
    |--------------------------------------------------------------------------
    */
=======
    Route::resource('ventas', VentaController::class)->except('show');
    Route::patch('/ventas/{venta}/validar', [VentaController::class, 'validar'])->name('ventas.validar');
>>>>>>> main

    Route::resource('usuarios', UsuarioController::class)
        ->except('show')
        ->parameters(['usuarios' => 'usuario']);

<<<<<<< HEAD
    /*
    |--------------------------------------------------------------------------
    | Administración del catálogo
    |--------------------------------------------------------------------------
    */

    Route::middleware('can:administrar-tienda')->group(function () {

        // Productos

        Route::get('/productos/create', [ProductoController::class, 'create'])
            ->name('productos.create');

        Route::post('/productos', [ProductoController::class, 'store'])
            ->name('productos.store');

        Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])
            ->name('productos.edit');

        Route::put('/productos/{producto}', [ProductoController::class, 'update'])
            ->name('productos.update');

        Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])
            ->name('productos.destroy');

        // Categorías

        Route::get('/categorias/create', [CategoriaController::class, 'create'])
            ->name('categorias.create');

        Route::post('/categorias', [CategoriaController::class, 'store'])
            ->name('categorias.store');

        Route::get('/categorias/{categoria}/edit', [CategoriaController::class, 'edit'])
            ->name('categorias.edit');

        Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])
            ->name('categorias.update');

        Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])
            ->name('categorias.destroy');

    });
=======
    Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
>>>>>>> main

    Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::get('/categorias/{categoria}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
});

require __DIR__.'/admin.php';
