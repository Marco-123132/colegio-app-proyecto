@extends('layouts.main')
@section('titulo', 'Matrícula')
@section('subtitulo', 'Gestión de matrículas')

@section('contenido')
<div>
    <div class="flex justify-between mb-6 text-sm">
        <span class="font-bold text-blue-600 text-base">Nueva Matrícula</span>
    </div>

    <form action="{{ route('matricula.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-sm">
    @csrf

        <!-- Datos del alumno -->
        <div>
            <h2 class="text-lg font-semibold text-[#073366] mb-4">Datos del alumno</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nombres *</label>
                    <input type="text" name="nombres" value="{{ old('nombres') }}" 
                        class="w-full border rounded-lg p-2.5 @error('nombres') border-red-500 @enderror" >
                    @error('nombres')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Apellidos *</label>
                    <input type="text" name="apellidos" value="{{ old('apellidos') }}" 
                        class="w-full border rounded-lg p-2.5 @error('apellidos') border-red-500 @enderror" >
                    @error('apellidos')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Fecha de nacimiento *</label>
                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" 
                        class="w-full border rounded-lg p-2.5 @error('fecha_nacimiento') border-red-500 @enderror" >
                    @error('fecha_nacimiento')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">DNI *</label>
                    <input type="text" name="dni" maxlength="8" value="{{ old('dni') }}" 
                        class="w-full border rounded-lg p-2.5 @error('dni') border-red-500 @enderror" >
                    @error('dni')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Género *</label>
                    <select name="genero" class="w-full border rounded-lg p-2.5 @error('genero') border-red-500 @enderror" >
                        <option value="">Seleccionar</option>
                        <option value="F" {{ old('genero') == 'F' ? 'selected' : '' }}>Femenino</option>
                        <option value="M" {{ old('genero') == 'M' ? 'selected' : '' }}>Masculino</option>
                    </select>
                    @error('genero')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Grado al que se matricula *</label>
                    <select name="grado" class="w-full border rounded-lg p-2.5 @error('grado') border-red-500 @enderror" >
                        <option value="">Seleccionar</option>
                        <option value="1" {{ old('grado') == '1' ? 'selected' : '' }}>1° Primaria</option>
                        <option value="2" {{ old('grado') == '2' ? 'selected' : '' }}>2° Primaria</option>
                        <option value="3" {{ old('grado') == '3' ? 'selected' : '' }}>3° Primaria</option>
                        <option value="4" {{ old('grado') == '4' ? 'selected' : '' }}>4° Primaria</option>
                        <option value="5" {{ old('grado') == '5' ? 'selected' : '' }}>5° Primaria</option>
                        <option value="6" {{ old('grado') == '6' ? 'selected' : '' }}>6° Primaria</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Datos del Apoderado -->
        <div class="mt-6 pt-6 border-t">
            <h2 class="text-lg font-semibold text-[#073366] mb-4">Datos del Apoderado</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nombres *</label>
                    <input type="text" name="nombres_apoderado" value="{{ old('nombres_apoderado') }}" 
                        class="w-full border rounded-lg p-2.5 @error('nombres_apoderado') border-red-500 @enderror" >
                    @error('nombres_apoderado')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Apellidos *</label>
                    <input type="text" name="apellidos_apoderado" value="{{ old('apellidos_apoderado') }}" 
                        class="w-full border rounded-lg p-2.5 @error('apellidos_apoderado') border-red-500 @enderror" >
                    @error('apellidos_apoderado')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Teléfono</label>
                    <input type="text" name="telefono_apoderado" maxlength="9" value="{{ old('telefono_apoderado') }}" 
                        class="w-full border rounded-lg p-2.5 @error('telefono_apoderado') border-red-500 @enderror">
                    @error('telefono_apoderado')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">DNI *</label>
                    <input type="text" name="dni_apoderado" maxlength="8" value="{{ old('dni_apoderado') }}" 
                        class="w-full border rounded-lg p-2.5 @error('dni_apoderado') border-red-500 @enderror" >
                    @error('dni_apoderado')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
      <!-- Carga de documentos -->
<div class="mt-6 pt-6 border-t">
    <h2 class="text-lg font-semibold text-[#073366] mb-4">Carga de Documentos</h2>
    <div class="grid grid-cols-1 gap-4">
        
        <!-- Comprobante de pago -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border rounded-lg p-3 gap-3 @error('comprobante_pago') border-red-500 @enderror">
            <div>
                <span class="block text-sm font-medium text-gray-800">
                    Comprobante de pago *
                </span>
                <span id="nombre_comprobante" class="text-xs text-green-600 font-medium"></span>
                @error('comprobante_pago')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <input type="file" id="comprobante_pago" name="comprobante_pago" accept=".pdf,.jpg,.jpeg,.png" class="hidden"
                    onchange="document.getElementById('nombre_comprobante').textContent = this.files[0]?.name || ''">
                <label for="comprobante_pago" 
                    class="inline-block py-2 px-4 rounded-lg text-sm font-medium bg-[#073366] text-white hover:bg-cyan-700 cursor-pointer">
                    Seleccionar archivo
                </label>
            </div>
        </div>

        <!-- Foto tamaño carnet -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border rounded-lg p-3 gap-3 @error('foto_carnet') border-red-500 @enderror">
            <div>
                <span class="block text-sm font-medium text-gray-800">
                    Foto tamaño carnet *
                </span>
                <span id="nombre_foto" class="text-xs text-green-600 font-medium"></span>
                @error('foto_carnet')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <input type="file" id="foto_carnet" name="foto_carnet" accept=".jpg,.jpeg,.png" class="hidden"
                    onchange="document.getElementById('nombre_foto').textContent = this.files[0]?.name || ''">
                <label for="foto_carnet" 
                    class="inline-block py-2 px-4 rounded-lg text-sm font-medium bg-[#073366] text-white hover:bg-cyan-700 cursor-pointer">
                    Seleccionar archivo
                </label>
            </div>
        </div>
<!-- Botones inferiores -->
        <div class="flex justify-between mt-8 pt-4 border-t">
            <a href="{{ route('matricula.index') }}" class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Guardar
            </button>
    </div>
</div>
        </div>

        </div>
    </form>
</div>
@endsection