<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TiendaController; 
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

// Nuevas rutas del laboratorio
Route::get('/tienda', [TiendaController::class, 'index']);
Route::get('/tienda/create', [TiendaController::class, 'create']);
Route::get('/tienda/{post}', [TiendaController::class, 'show']);
Route::get('/contenido/{post}/{categoria}', [TiendaController::class, 'listado']);
Route::get('/lista/{post}/{categoria?}', [TiendaController::class, 'listado']);

?>