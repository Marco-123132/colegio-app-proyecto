<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\ControllerMatricula;
use App\Http\Controllers\ControllerEstudiantes;
use App\Http\Controllers\ControllerPagos;
use App\Http\Controllers\ControllerReportes;
use App\Http\Controllers\ControllerConfiguracion;


Route::get('/login', function () {
    return view('auth.login');
})->name('login');


Route::post('/login', function () {
    return redirect()->route('matricula.create');
});


Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');


Route::get('/', function () {
    return view('inicio');
})->name('inicio')->middleware('auth');

Route::get('/matricula', [ControllerMatricula::class, 'index'])->name('matricula.index');
Route::post('/matricula', [ControllerMatricula::class, 'store'])->name('matricula.store');
Route::get('/matricula/crear', [ControllerMatricula::class, 'create'])->name('matricula.create');
Route::get('/estudiantes', [ControllerEstudiantes::class, 'index'])->name('estudiante.index');

Route::get('/pagos', [ControllerPagos::class, 'index'])->name('pagos.index');
Route::get('/reportes', [ControllerReportes::class, 'index'])->name('reportes.index');

Route::get('/configuracion', [ControllerConfiguracion::class, 'index'])->name('configuracion.index');