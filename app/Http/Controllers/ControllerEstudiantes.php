<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class ControllerEstudiantes extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::with('matriculas')->get();
        return view('estudiantes.index', compact('estudiantes'));
    }
}
