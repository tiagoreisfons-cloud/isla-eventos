<?php

use App\Http\Controllers\EventoController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\TipoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/eventos', [EventoController::class, 'index'])->name('eventos.index');
Route::get('/eventos/criar', [EventoController::class, 'create'])
    ->name('eventos.create');
Route::post('/eventos', [EventoController::class, 'store'])->name('eventos.store');
Route::get('/eventos/tipo/{tipo}', [EventoController::class, 'porTipo'])->name('eventos.tipo');
Route::get('/eventos/{evento}', [EventoController::class, 'show'])
    ->whereNumber('evento')
    ->name('eventos.show');
Route::get('/eventos/{evento}/editar', [EventoController::class, 'edit'])
    ->whereNumber('evento')
    ->name('eventos.edit');
Route::put('/eventos/{evento}', [EventoController::class, 'update'])
    ->whereNumber('evento')
    ->name('eventos.update');
Route::delete('/eventos/{evento}', [EventoController::class, 'destroy'])
    ->whereNumber('evento')
    ->name('eventos.destroy');

Route::get('/tipos/{tipo:slug}', [TipoController::class, 'show'])->name('tipos.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});