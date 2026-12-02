<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ClienteAdminController;
use App\Http\Controllers\Admin\PedidoAdminController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Ruta temporal de inicio (en la Fase 5 mostraremos aquí el catálogo)
Route::get('/', function () {
    return view('layouts.app');
})->name('tienda.index');

// Rutas de Autenticación
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas del Panel Administrativo (protegidas por login + rol admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categorias', CategoriaController::class)->except(['show']);
    Route::resource('productos', ProductoController::class)->except(['show']);
    Route::get('pedidos', [PedidoAdminController::class, 'index'])->name('pedidos.index');
    Route::get('pedidos/{pedido}', [PedidoAdminController::class, 'show'])->name('pedidos.show');
    Route::patch('pedidos/{pedido}/estado', [PedidoAdminController::class, 'actualizarEstado'])->name('pedidos.estado');
    Route::get('clientes', [ClienteAdminController::class, 'index'])->name('clientes.index');
});