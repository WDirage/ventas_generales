<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PlatilloController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\Admin\PedidoController as AdminPedidoController;
use App\Http\Controllers\Admin\ReporteController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('pedidos', PedidoController::class)
        ->only(['index', 'create', 'store', 'show']);
    Route::get('/carrito', [CarritoController::class, 'index'])
        ->name('carrito.index');
    Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])
        ->name('carrito.agregar');
    Route::post('/carrito/eliminar', [CarritoController::class, 'eliminar'])
        ->name('carrito.eliminar');
    Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])
        ->name('carrito.vaciar');
    Route::post('/carrito/confirmar', [CarritoController::class, 'confirmar'])
        ->name('carrito.confirmar');
    Route::get('/carrito', [CarritoController::class, 'index'])
        ->name('carrito.index');
    Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])
        ->name('carrito.agregar');
    Route::post('/carrito/eliminar', [CarritoController::class, 'eliminar'])
        ->name('carrito.eliminar');
    Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])
        ->name('carrito.vaciar');
    Route::post('/carrito/actualizar', [CarritoController::class, 'actualizar'])
        ->name('carrito.actualizar');
    Route::post('/carrito/confirmar', [CarritoController::class, 'confirmar'])
        ->name('carrito.confirmar');
    Route::post('/carrito/aumentar', [CarritoController::class, 'aumentar'])
        ->name('carrito.aumentar');
    Route::post('/carrito/disminuir', [CarritoController::class, 'disminuir'])
        ->name('carrito.disminuir');
    Route::get('/mis-pedidos/{pedido}', [PedidoController::class, 'show'])
        ->name('pedidos.show');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('platillos', PlatilloController::class);
        Route::resource('usuarios', UsuarioController::class);
        Route::resource('pedidos', AdminPedidoController::class);
        Route::patch('pedidos/{pedido}/estado', [AdminPedidoController::class, 'actualizarEstado'])
            ->name('pedidos.estado');
        Route::get('/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');
        Route::get('/reportes/pdf', [ReporteController::class, 'pdf'])
            ->name('reportes.pdf');
    });

require __DIR__.'/auth.php';
