@extends('layouts.main')
@section('titulo', 'Matrícula')
@section('subtitulo', 'Gestión de matrículas')

@section('contenido')
<div>
    <div class="mb-4">
        <a href="{{ route('matricula.index') }}" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
            <i class="fa-solid fa-arrow-left"></i> Regresar
        </a>
    </div>

    <!-- Indicadores de pasos -->
    <div class="flex justify-between mb-8 text-sm">
        <span id="tab-1" class="font-bold text-blue-600">1. Datos del alumno</span>
        <span id="tab-2" class="text-gray-400">2. Datos del apoderado</span>
        <span id="tab-3" class="text-gray-400">3. Documentos</span>
        <span id="tab-4" class="text-gray-400">4. Confirmación</span>
    </div>

    <form id="form-matricula" action="{{ route('matricula.create') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <!-- PASO 1: Datos del alumno -->
        <div id="paso-1" class="paso-formulario">
            <h2 class="text-lg font-semibold text-[#073366] mb-4">Datos del alumno</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nombres *</label>
                    <input type="text" name="nombres" class="w-full border rounded-lg p-2.5" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Apellidos *</label>
                    <input type="text" name="apellidos" class="w-full border rounded-lg p-2.5" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Fecha de nacimiento *</label>
                    <input type="date" name="fecha_nacimiento" class="w-full border rounded-lg p-2.5" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">DNI *</label>
                    <input type="text" name="dni" class="w-full border rounded-lg p-2.5" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Género *</label>
                    <select name="genero" class="w-full border rounded-lg p-2.5" required>
                        <option value="">Seleccionar</option>
                        <option value="F">Femenino</option>
                        <option value="M">Masculino</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Grado al que postula *</label>
                    <select name="grado" class="w-full border rounded-lg p-2.5" required>
                        <option value="">Seleccionar</option>
                        <option value="1">1° Primaria</option>
                        <option value="2">2° Primaria</option>
                        <option value="3">3° Primaria</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- PASO 2: Datos del apoderado -->
        <div id="paso-2" class="paso-formulario hidden mt-8 pt-6 border-t">
            <h2 class="text-lg font-semibold text-[#073366] mb-4">Datos del apoderado</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nombres del apoderado *</label>
                    <input type="text" name="apoderado_nombres" class="w-full border rounded-lg p-2.5" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">DNI del apoderado *</label>
                    <input type="text" name="apoderado_dni" class="w-full border rounded-lg p-2.5" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Teléfono *</label>
                    <input type="text" name="apoderado_telefono" class="w-full border rounded-lg p-2.5" required>
                </div>
            </div>
        </div>

        <!-- PASO 3: Documentos -->
        <div id="paso-3" class="paso-formulario hidden mt-8 pt-6 border-t">

    <h2 class="text-lg font-semibold text-[#073366] mb-2">
        Carga de documentos
    </h2>

    <p class="text-gray-600 text-sm mb-6">
        Adjunta los documentos requeridos para completar la matrícula.
    </p>

    <div class="space-y-4">

        <!-- DNI -->
        <div class="flex items-center justify-between border border-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl text-green-600">📄</span>
                <div>
                    <h3 class="font-semibold text-gray-700">Copia de DNI del estudiante *</h3>
                    <p id="nombre-dni" class="text-xs text-gray-500">Ningún archivo seleccionado</p>
                </div>
            </div>
            <label for="dni" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg cursor-pointer text-sm">
                ⬆ Subir archivo
            </label>
            <input type="file" id="dni" name="dni" accept=".pdf,.jpg,.jpeg,.png"
                   class="hidden" required onchange="mostrarArchivo(this,'nombre-dni')">
        </div>

        <!-- PARTIDA -->
        <div class="flex items-center justify-between border border-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl text-green-600">📄</span>
                <div>
                    <h3 class="font-semibold text-gray-700">Partida de nacimiento *</h3>
                    <p id="nombre-partida" class="text-xs text-gray-500">Ningún archivo seleccionado</p>
                </div>
            </div>
            <label for="partida" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg cursor-pointer text-sm">
                ⬆ Subir archivo
            </label>
            <input type="file" id="partida" name="partida" accept=".pdf,.jpg,.jpeg,.png"
                   class="hidden" required onchange="mostrarArchivo(this,'nombre-partida')">
        </div>

        <!-- FOTO -->
        <div class="flex items-center justify-between border border-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl text-green-600">🖼️</span>
                <div>
                    <h3 class="font-semibold text-gray-700">Foto tamaño carné *</h3>
                    <p id="nombre-foto" class="text-xs text-gray-500">Ningún archivo seleccionado</p>
                </div>
            </div>
            <label for="foto" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg cursor-pointer text-sm">
                ⬆ Subir archivo
            </label>
            <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png"
                   class="hidden" required onchange="mostrarArchivo(this,'nombre-foto')">
        </div>

        <!-- CONSTANCIA -->
        <div class="flex items-center justify-between border border-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl text-green-600">📄</span>
                <div>
                    <h3 class="font-semibold text-gray-700">Constancia de estudios *</h3>
                    <p id="nombre-constancia" class="text-xs text-gray-500">Ningún archivo seleccionado</p>
                </div>
            </div>
            <label for="constancia" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg cursor-pointer text-sm">
                ⬆ Subir archivo
            </label>
            <input type="file" id="constancia" name="constancia" accept=".pdf,.jpg,.jpeg,.png"
                   class="hidden" required onchange="mostrarArchivo(this,'nombre-constancia')">
        </div>

        <!-- COMPROBANTE -->
        <div class="flex items-center justify-between border border-gray-200 rounded-xl p-4">
            <div class="flex items-center gap-3">
                <span class="text-2xl text-green-600">📄</span>
                <div>
                    <h3 class="font-semibold text-gray-700">Comprobante de pago *</h3>
                    <p id="nombre-comprobante" class="text-xs text-gray-500">Ningún archivo seleccionado</p>
                </div>
            </div>
            <label for="comprobante" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg cursor-pointer text-sm">
                ⬆ Subir archivo
            </label>
            <input type="file" id="comprobante" name="comprobante" accept=".pdf,.jpg,.jpeg,.png"
                   class="hidden" required onchange="mostrarArchivo(this,'nombre-comprobante')">
        </div>

    </div>

</div>

<script>
function mostrarArchivo(input, id) {
    const texto = document.getElementById(id);

    if (input.files.length > 0) {
        const archivo = input.files[0];

        if (archivo.size > 5 * 1024 * 1024) {
            alert('El archivo no debe superar los 5 MB.');
            input.value = '';
            texto.textContent = 'Ningún archivo seleccionado';
            return;
        }

        texto.textContent = '✓ ' + archivo.name;
        texto.classList.remove('text-gray-500');
        texto.classList.add('text-green-600');
    }
}
</script>

        <!-- PASO 4: Confirmación -->
        <div id="paso-4" class="paso-formulario hidden mt-8 pt-6 border-t">
            <h2 class="text-lg font-semibold text-[#073366] mb-4">Confirmación</h2>
            <p class="text-gray-600 text-sm">Revisa que todos los datos sean correctos antes de finalizar la matrícula.</p>
        </div>

        <!-- Botones inferiores -->
        <div class="flex justify-between mt-8 pt-4 border-t">
            <button type="button" id="btn-anterior" class="px-5 py-2 border rounded-lg text-gray-600">Cancelar</button>
            <button type="button" id="btn-siguiente" onclick="avanzarPaso()" class="px-6 py-2 bg-blue-600 text-white rounded-lg">Siguiente</button>
        </div>
    </form>
</div>

<script>
    let pasoActual = 1;
    const totalPasos = 4;

    function avanzarPaso() {
        const contenedorActual = document.getElementById('paso-' + pasoActual);
        const inputs = contenedorActual.querySelectorAll('input[required], select[required]');
        let valido = true;

        for (let input of inputs) {
            if (!input.checkValidity()) {
                input.reportValidity();
                valido = false;
                break;
            }
        }

        if (!valido) return;

        if (pasoActual < totalPasos) {
            pasoActual++;

            const siguienteContenedor = document.getElementById('paso-' + pasoActual);
            siguienteContenedor.classList.remove('hidden');

            const tab = document.getElementById('tab-' + pasoActual);
            tab.classList.remove('text-gray-400');
            tab.classList.add('font-bold', 'text-blue-600');

            document.getElementById('btn-anterior').textContent = 'Anterior';
            if (pasoActual === totalPasos) {
                document.getElementById('btn-siguiente').textContent = 'Finalizar matrícula';
            }

            siguienteContenedor.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            document.getElementById('form-matricula').submit();
        }
    }

    document.getElementById('btn-anterior').addEventListener('click', function() {
        if (pasoActual === 1) {
            window.location.href = "{{ route('matricula.index') }}";
            return;
        }

        document.getElementById('paso-' + pasoActual).classList.add('hidden');

        const tab = document.getElementById('tab-' + pasoActual);
        tab.classList.add('text-gray-400');
        tab.classList.remove('font-bold', 'text-blue-600');

        pasoActual--;

        document.getElementById('btn-siguiente').textContent = 'Siguiente';
        if (pasoActual === 1) {
            document.getElementById('btn-anterior').textContent = 'Cancelar';
        }
    });
</script>
@endsection