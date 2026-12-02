<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteAdminController;
use App\Http\Controllers\Admin\PedidoAdminController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

// Tienda pública (Catálogo)
Route::get('/', [TiendaController::class, 'index'])->name('tienda.index');

// Autenticación
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas del Cliente autenticado (Carrito y Pedidos)
Route::middleware('auth')->group(function () {
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::patch('/carrito/actualizar/{detalle}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/eliminar/{detalle}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');

    Route::get('/mis-pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
    Route::get('/mis-pedidos/{pedido}', [PedidoController::class, 'show'])->name('pedidos.show');
});

// Rutas del Panel Administrativo
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categorias', CategoriaController::class)->except(['show']);
    Route::resource('productos', ProductoController::class)->except(['show']);
    Route::get('pedidos', [PedidoAdminController::class, 'index'])->name('pedidos.index');
    Route::get('pedidos/{pedido}', [PedidoAdminController::class, 'show'])->name('pedidos.show');
    Route::patch('pedidos/{pedido}/estado', [PedidoAdminController::class, 'actualizarEstado'])->name('pedidos.estado');
    Route::get('clientes', [ClienteAdminController::class, 'index'])->name('clientes.index');
});