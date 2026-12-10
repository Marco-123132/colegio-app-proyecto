<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ControllerMatricula;
use App\Http\Controllers\ControllerEstudiantes;
use App\Http\Controllers\ControllerPagos;
use App\Http\Controllers\ControllerReportes;
use App\Http\Controllers\ControllerConfiguracion;


Route::get('/', function () {
    return view('welcome');
})->name('inicio')->middleware('auth');


Route::get('/matricula', [ControllerMatricula::class, 'index'])->name('matricula.index');
Route::post('/matricula', [ControllerMatricula::class, 'store'])->name('matricula.store');
Route::get('/matricula/crear', [ControllerMatricula::class, 'create'])->name('matricula.create');
Route::get('/matricula/{id}', [ControllerMatricula::class, 'show'])->name('matricula.show');
Route::get('/matricula/{id}/editar', [ControllerMatricula::class, 'edit'])->name('matricula.edit');
Route::get('/estudiantes', [ControllerEstudiantes::class, 'index'])->name('estudiante.index');
Route::get('/pagos', [ControllerPagos::class, 'index'])->name('pagos.index');
Route::get('/pagos/create', [ControllerPagos::class, 'create'])->name('pagos.create');
Route::post('/pagos', [ControllerPagos::class, 'store'])->name('pagos.store');
Route::get('/reportes', [ControllerReportes::class, 'index'])->name('reportes.index');
Route::delete('/matricula/{id}', [ControllerMatricula::class, 'destroy'])->name('matricula.destroy');

Route::get('/configuracion', [ControllerConfiguracion::class, 'index'])->name('configuracion.index');
