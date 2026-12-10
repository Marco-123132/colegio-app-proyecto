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
<form action="{{ route('matricula.index') }}" method="GET" class="flex items-center gap-3 w-full mb-4">
    <div class="relative flex-1">
        <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5"></i>
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre, DNI o grado..." class="w-full pl-9 pr-4 py-2 text-sm bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500" />
    </div>
    <select name="grado" onchange="this.form.submit()" class="min-w-[180px] px-3 py-2 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-blue-500">
        <option value="">Todos los grados</option>
        <option value="1" {{ request('grado') == '1' ? 'selected' : '' }}>1° Grado</option>
        <option value="2" {{ request('grado') == '2' ? 'selected' : '' }}>2° Grado</option>
        <option value="3" {{ request('grado') == '3' ? 'selected' : '' }}>3° Grado</option>
        <option value="4" {{ request('grado') == '4' ? 'selected' : '' }}>4° Grado</option>
        <option value="5" {{ request('grado') == '5' ? 'selected' : '' }}>5° Grado</option>
        <option value="6" {{ request('grado') == '6' ? 'selected' : '' }}>6° Grado</option>
    </select>
    <button type="submit" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        Buscar
    </button>
    @if(request('buscar') || request('grado'))
        <a href="{{ route('matricula.index') }}" class="px-3 py-2 text-sm text-slate-600 bg-slate-100 rounded-lg hover:bg-slate-200">
            Limpiar
        </a>
    @endif
</form>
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
    @foreach ($matriculas as $matricula)
    <tr>
        <td class="p-4">{{ $loop->iteration }}</td>
        <td class="p-4 font-medium text-slate-800">
            {{ $matricula->estudiante->nombres ?? '' }} {{ $matricula->estudiante->apellidos ?? '' }}
        </td>
        <td class="p-4">{{ $matricula->grado }}</td>
        <td class="p-4">
            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                {{ $matricula->estado }}
            </span>
        </td>
        <td class="p-4">
    <div class="flex items-center justify-center gap-3">
        <a href="#" onclick="window.print()" title="Imprimir" class="text-slate-600 hover:text-emerald-600"><i data-lucide="printer" class="w-4 h-4"></i></a>
    </div>
</td>
    </tr>
    @endforeach
</tbody>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection