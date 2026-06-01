<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarritoController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::redirect('/', '/vehiculos');

    Route::get('vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index');
    Route::get('vehiculos/create', [VehiculoController::class, 'create'])->name('vehiculos.create')->middleware('role:administrador');
    Route::post('vehiculos', [VehiculoController::class, 'store'])->name('vehiculos.store')->middleware('role:administrador');
    Route::get('vehiculos/{vehiculo}/edit', [VehiculoController::class, 'edit'])->name('vehiculos.edit')->middleware('role:administrador');
    Route::put('vehiculos/{vehiculo}', [VehiculoController::class, 'update'])->name('vehiculos.update')->middleware('role:administrador');
    Route::delete('vehiculos/{vehiculo}', [VehiculoController::class, 'destroy'])->name('vehiculos.destroy')->middleware('role:administrador');
    Route::get('vehiculos/{vehiculo}', [VehiculoController::class, 'show'])->name('vehiculos.show');

    Route::get('marcas', [MarcaController::class, 'index'])->name('marcas.index');
    Route::get('marcas/create', [MarcaController::class, 'create'])->name('marcas.create')->middleware('role:administrador');
    Route::post('marcas', [MarcaController::class, 'store'])->name('marcas.store')->middleware('role:administrador');
    Route::get('marcas/{marca}/edit', [MarcaController::class, 'edit'])->name('marcas.edit')->middleware('role:administrador');
    Route::put('marcas/{marca}', [MarcaController::class, 'update'])->name('marcas.update')->middleware('role:administrador');
    Route::delete('marcas/{marca}', [MarcaController::class, 'destroy'])->name('marcas.destroy')->middleware('role:administrador');
    Route::get('marcas/{marca}', [MarcaController::class, 'show'])->name('marcas.show');

    Route::get('perfil', [ProfileController::class, 'edit'])->name('perfil.edit');
    Route::put('perfil', [ProfileController::class, 'update'])->name('perfil.update');
    Route::put('perfil/password', [ProfileController::class, 'updatePassword'])->name('perfil.password');

    Route::middleware(['role:usuario'])->group(function () {
        Route::get('carrito', [CarritoController::class, 'index'])->name('carrito.index');
        Route::post('carrito/agregar/{vehiculo}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
        Route::post('carrito/aumentar/{itemId}', [CarritoController::class, 'aumentar'])->name('carrito.aumentar');
        Route::post('carrito/disminuir/{itemId}', [CarritoController::class, 'disminuir'])->name('carrito.disminuir');
        Route::delete('carrito/{itemId}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
        Route::post('carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
        Route::post('carrito/comprar', [CarritoController::class, 'comprar'])->name('carrito.comprar');
    });
});
