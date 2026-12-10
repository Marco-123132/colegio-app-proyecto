<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use App\Models\Matricula;
use App\Models\Estudiante;
use App\Models\Apoderado;



class ControllerMatricula extends Controller
{
   public function index(Request $request)
{
    $query = Matricula::with('estudiante');

    // Filtro del buscador (nombre, apellido, DNI o grado)
    if ($request->filled('buscar')) {
        $buscar = $request->buscar;
        $query->where(function ($q) use ($buscar) {
            $q->where('grado', 'like', "%{$buscar}%")
              ->orWhereHas('estudiante', function ($qEst) use ($buscar) {
                  $qEst->where('nombres', 'like', "%{$buscar}%")
                       ->orWhere('apellidos', 'like', "%{$buscar}%")
                       ->orWhere('dni', 'like', "%{$buscar}%");
              });
        });
    }

    // Filtro del select de grados
    if ($request->filled('grado')) {
        $query->where('grado', $request->grado);
    }

    $matriculas = $query->latest()->get();

    return view('matricula.index', compact('matriculas'));
}

    public function create()
    {
        return view('matricula.create');
    }

    public function store(Request $request)
{
    $request->validate([
        // Datos del alumno
        'nombres'             => 'required|string|max:100',
        'apellidos'           => 'required|string|max:100',
        'fecha_nacimiento'    => 'required|date|before:today',
        'dni'                 => 'required|digits:8',
        'genero'              => 'required|in:F,M',
        'grado'               => 'required|string|max:50',

        // Datos del apoderado
        'nombres_apoderado'   => 'required|string|max:100',
        'apellidos_apoderado' => 'required|string|max:100',
        'telefono_apoderado'  => 'nullable|digits:9',
        'dni_apoderado'       => 'required|digits:8',

        // Documentos (opcionales por ahora si aún no agregaste sus columnas en la BD)
        'comprobante_pago'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'foto_carnet'         => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
    ]);

    // 1. Guardar Apoderado
   $apoderado = Apoderado::firstOrCreate(
    ['dni' => $request->dni_apoderado],
    [
        'nombres'   => $request->nombres_apoderado,
        'apellidos' => $request->apellidos_apoderado,
        'telefono'  => $request->telefono_apoderado ?? '',
    ]
);
    // 2. Guardar Estudiante
$estudiante = Estudiante::firstOrCreate(
    ['dni' => $request->dni],
    [
        'nombres'          => $request->nombres,
        'apellidos'        => $request->apellidos,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'apoderado'        => $request->nombres_apoderado . ' ' . $request->apellidos_apoderado,
        'telefono'         => $request->telefono_apoderado ?? '',
    ]
);
// Determinar el estado según si adjuntó comprobante de pago
$estadoPago = $request->hasFile('comprobante_pago') ? 'pagado' : 'pendiente';

// 3. Guardar Matrícula
Matricula::create([
    'estudiante_id'   => $estudiante->id,
    'apoderado_id'    => $apoderado->id,
    'grado'           => $request->grado,
    'estado'          => $estadoPago,
    'fecha_matricula' => now(),
]);
    return redirect()->route('matricula.index')->with('success', 'Matrícula registrada correctamente.');
}
public function destroy($id)
{
    $matricula = Matricula::findOrFail($id);
    $matricula->delete();

    return redirect()->route('matricula.index')->with('success', 'Matrícula eliminada correctamente.');
}
}