@extends('layouts.main')
@section('titulo', 'Lista de Matrículas')
@section('subtitulo', ' ')
@section('contenido')
<div>
    <!-- Botón Nueva matrícula -->
    <div class="mb-4 flex justify-end">
        <a href="{{ route('matricula.create') }}" class="inline-flex items-center gap-2 text-blue-600 font-medium hover:text-blue-800">
            <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm">+</span>
            Nueva matrícula
        </a>
    </div>

    <!-- Buscador y Filtro -->
    <div class="flex items-center gap-3 w-full mb-4">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5"></i>
            <input type="text" placeholder="Buscar por nombre, DNI o grado..." class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500" />
        </div>
        <select class="min-w-[180px] px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500">
            <option value="">Todos los grados</option>
            <option value="1">1° Grado</option>
            <option value="2">2° Grado</option>
        </select>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase">
                    <th class="p-4">N°</th>
                    <th class="p-4">Nombre Completo</th>
                    <th class="p-4">Grado</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                @php
                    $alumnos = [
                        ['Sofía Torres García', '1° Secundaria', 'Activo'],
                        ['Mateo Rojas Díaz', '2° Primaria', 'Activo'],
                        ['Valentina Castillo Pérez', '1° Primaria', 'Pendiente'],
                        ['Diego Fernández Ruiz', '3° Secundaria', 'Activo'],
                    ];
                @endphp

                @foreach($alumnos as $i => $alumno)
                <tr class="hover:bg-slate-50">
                    <td class="p-4">{{ $i + 1 }}</td>
                    <td class="p-4 font-medium text-slate-800">{{ $alumno[0] }}</td>
                    <td class="p-4">{{ $alumno[1] }}</td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $alumno[2] == 'Activo' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $alumno[2] }}
                        </span>
                    </td>
                    <td class="p-4">
                        <div class="flex items-center justify-center gap-3">
                            <a href="#" title="Ver" class="text-slate-600 hover:text-blue-600"><i data-lucide="eye" class="w-4 h-4"></i></a>
                            <a href="#" title="Editar" class="text-slate-600 hover:text-amber-600"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                            <a href="#" onclick="window.print()" title="Imprimir" class="text-slate-600 hover:text-emerald-600"><i data-lucide="printer" class="w-4 h-4"></i></a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection