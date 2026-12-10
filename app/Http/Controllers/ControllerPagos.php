<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\Matricula;

class ControllerPagos extends Controller
{
    public function index()
{
    // Cambia 'estado', 'pagado' por el nombre exacto de la columna y valor de tu tabla matriculas
    $matriculas = Matricula::with('estudiante')->where('estado', 'pagado')->get();

    return view('pagos.index', compact('matriculas'));
}

    public function create()
    {
        $matricula= Matricula::with(['autore', 'categoria'])->get();
        $estudiantes = Estudiante::get();
        return view('pagos.create',compact('estudiantes','matricula'));
    }
    
    public function store(Request $request)
    {
        //
    }
    
    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
