<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\AsistenciaController;

Route::get('/', [AlumnoController::class, 'index'])
    ->name('dashboard');

Route::post('/alumnos', [AlumnoController::class, 'store'])
    ->name('alumnos.store');

Route::get('/grupo/{id}', [GrupoController::class, 'show'])
    ->name('grupo.show');

/* ASISTENCIA */
Route::post('/asistencia/guardar', [AsistenciaController::class, 'guardar'])
    ->name('asistencia.guardar');

Route::get('/grupo/{id}/historial', [AsistenciaController::class, 'historial'])
    ->name('grupo.historial');

Route::get('/grupo/{id}/fecha/{fecha}', [AsistenciaController::class, 'verFecha'])
    ->name('grupo.fecha');

Route::post('/asistencia/actualizar/{grupo}/{fecha}', [AsistenciaController::class, 'actualizar'])
    ->name('asistencia.actualizar');

Route::get('/grupo/{id}/rango', [AsistenciaController::class, 'rango'])
    ->name('grupo.rango');

    Route::delete('/alumno/{id}', [AlumnoController::class, 'destroy'])
    ->name('alumno.destroy');

Route::delete('/asistencia/eliminar/{grupo}/{fecha}', [AsistenciaController::class, 'eliminarLista'])
    ->name('asistencia.eliminarLista');

    Route::get('/alumno/eliminar/{id}', [AlumnoController::class, 'destroy'])
    ->name('alumno.eliminar');