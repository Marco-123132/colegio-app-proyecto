@extends('layouts.main')
@section('subtitulo','Prestamos')
@section('boton-crear')
<a href="{{ route('pagos.create') }}" class="bg-cyan-700 text-white px-4 py-2 rounded hover:bg-cyan-500">Crear Prestamo</a>
@endsection
@section('contenido')
<h1>Lista de Pagos</h1>
@if(session('correcto'))
<div class="bg-green-500 text-white px-4 py-2 rounded mb-4">
    {{ session('correcto') }}
</div>
@endif
@if(session('error'))
<div class="bg-red-500 text-white px-4 py-2 rounded mb-4">
    {{ session('error') }}
</div>
@endif
<div class="w-full overflow-auto">
    <table class="min-w-full shadow-2xs divide-y divide-x divide-gray-200 bg-white rounded border border-gray-200">
        <thead class="bg-gray-200 border border-gray-300">
            <tr>
                <th class="py-2 text-left px-2">Estudiante</th>
                <th class="py-2 text-left px-2">Concepto</th>
                <th class="py-2 text-left px-2">Monto</th>
                <th class="py-2 text-center px-2">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-x divide-gray-200">
            @foreach ($matriculas as $estudiante)
            <tr>
                <td class="px-2 py-2">{{ $estudiante->nombre }}</td>
                <td class="px-2 py-2">{{ $estudiante->concepto }}</td>
                <td class="px-2 py-2">{{ $estudiante->monto }}</td>
                <td class="px-2 py-2 flex space-x-1 justify-center">
                    <a href="{{ route('pagos.edit',$estudiante->id) }}" class="px-4 py-1 bg-green-600 text-white rounded">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="rounded px-4 py-1 bg-red-600 text-white" 
                        onclick="document.getElementById('modal-delete-{{ $estudiante->id }}').classList.remove('hidden')">
                        <i class="fas fa-trash"></i>
                    </button>
                    <div class="fixed inset-0 bg-black/30 z-50 flex items-center justify-center hidden" id="modal-delete-{{ $libro->id }}"> <!--CONFIRMAR ELIMINAR -->
                        <div class="bg-white p-5 rounded shadow-lg"><!-- Contenido del MOdal -->
                            <h1 class="bg-red-400 p-2 rounded">Confirmar Eliminación</h1>
                            <p class="px-2 mt-4 mb-4">
                                ¿Estás seguro de que deseas eliminar este pago?
                            </p>
                            <div class="bg-gray-200 p-2 rounded flex justify-end space-x-2">
                                <button type="button" class="px-4 py-1 bg-gray-400 text-white rounded" onclick="document.getElementById('modal-delete-{{ $libro->id }}').classList.add('hidden')">Cancelar</button>
                                <form action="{{ route('pagos.destroy',$libro->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-1 bg-red-600 text-white rounded">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection