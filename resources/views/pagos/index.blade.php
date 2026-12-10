@extends('layouts.main')
@section('subtitulo', 'Pagos')

@section('boton-crear')
    <a href="{{ route('pagos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">
        + Nuevo Pago
    </a>
@endsection

@section('contenido')
    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-100 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase bg-slate-50">
                    <th class="p-4">N°</th>
                    <th class="p-4">Estudiante</th>
                    <th class="p-4">Concepto</th>
                    <th class="p-4">Monto (S/)</th>
                    <th class="p-4">Fecha</th>
                    <th class="p-4">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                @forelse ($pagos as $pago)
                <tr>
                    <td class="p-4">{{ $loop->iteration }}</td>
                    <td class="p-4 font-medium text-slate-800">
                        {{ $pago->estudiante?->nombres }} {{ $pago->estudiante?->apellidos }}
                    </td>
                    <td class="p-4">{{ $pago->concepto }}</td>
                    <td class="p-4 font-semibold text-slate-800">S/ {{ number_format($pago->monto, 2) }}</td>
                    <td class="p-4">{{ $pago->fecha_pago }}</td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                            {{ $pago->estado }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-4 text-center text-slate-400">
                        No hay pagos registrados aún.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
