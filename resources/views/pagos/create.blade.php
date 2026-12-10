@extends('layouts.main')
@section('subtitulo', 'Nuevo Pago')

@section('boton-crear')
    <a href="{{ route('pagos.index') }}" class="bg-slate-600 text-white px-4 py-2 rounded-lg hover:bg-slate-700 text-sm font-medium">
        Regresar
    </a>
@endsection

@section('contenido')
    <form action="{{ route('pagos.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm max-w-2xl">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Estudiante *</label>
                <select name="estudiante_id" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">Seleccione un estudiante...</option>
                    @foreach ($estudiantes as $estudiante)
                        <option value="{{ $estudiante->id }}">
                            {{ $estudiante->dni }} - {{ $estudiante->nombres }} {{ $estudiante->apellidos }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Concepto *</label>
                <input type="text" name="concepto" placeholder="Ej. Matrícula 2026 / Pensión Marzo" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Monto (S/) *</label>
                <input type="number" step="0.01" name="monto" placeholder="150.00" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Fecha de pago *</label>
                <input type="date" name="fecha_pago" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('pagos.index') }}" class="px-4 py-2 border border-slate-200 rounded-lg text-sm text-slate-600 hover:bg-slate-50">
                Cancelar
            </a>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                Guardar Pago
            </button>
        </div>
    </form>
@endsection