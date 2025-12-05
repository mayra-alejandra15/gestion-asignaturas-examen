<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;

Route::get('/asignaturas', [AsignaturaController::class, 'listar']);
Route::get('/asignaturas/crear', [AsignaturaController::class, 'create']);
Route::get('/asignaturas-vista', [AsignaturaController::class, 'listar']);