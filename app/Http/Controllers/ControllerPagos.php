<?php

namespace App\Http\Controllers;

use App\Models\Pagos;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class ControllerPagos extends Controller
{
    public function index()
{
    $pagos = Pagos::with('estudiante')->orderBy('id', 'desc')->get();
    return view('pagos.index', compact('pagos'));
}

    public function create()
    {
        $estudiantes = Estudiante::all();
        return view('pagos.create', compact('estudiantes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'concepto'      => 'required|string|max:150',
            'monto'         => 'required|numeric|min:0',
            'fecha_pago'    => 'required|date',
        ]);

        Pagos::create([
            'estudiante_id' => $request->estudiante_id,
            'concepto'      => $request->concepto,
            'monto'         => $request->monto,
            'fecha_pago'    => $request->fecha_pago,
            'estado'        => 'pagado',
        ]);

        return redirect()->route('pagos.index')->with('success', 'Pago registrado correctamente.');
    }
}