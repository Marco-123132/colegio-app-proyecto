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
        <span id="tab-4" class="text-gray-400">4. Pagos y comprobantes</span>
        <span id="tab-4" class="text-gray-400">5. Matricula registrada</span>
    </div>

    
    <form id="form-matricula" action="{{ route('matricula.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-sm">
        @csrf

        <!-- PASO 1: Datos del alumno -->
        <div id="paso-1" class="paso">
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
        <div id="paso-2" class="paso hidden mt-8 pt-6 border-t">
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
        <div id="paso-3" class="paso hidden mt-8 pt-6 border-t">
            <h2 class="text-lg font-semibold text-[#073366] mb-2">Carga de documentos</h2>
            <p class="text-gray-600 text-sm mb-6">Adjunta los documentos requeridos para completar la matrícula.</p>

            <div class="space-y-4">
                <div class="flex items-center justify-between border border-gray-200 rounded-xl p-4">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🖼️</span>
                        <div>
                            <h3 class="font-semibold text-gray-700">Foto tamaño carné *</h3>
                            <p id="nombre-foto" class="text-xs text-gray-500">Ningún archivo seleccionado</p>
                        </div>
                    </div>
                    <label for="foto" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg cursor-pointer text-sm">⬆ Subir archivo</label>
                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" class="hidden" required onchange="validarArchivo(this, 'nombre-foto')">
                </div>

                <div class="flex items-center justify-between border border-gray-200 rounded-xl p-4">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">📄</span>
                        <div>
                            <h3 class="font-semibold text-gray-700">Comprobante de pago *</h3>
                            <p id="nombre-comprobante" class="text-xs text-gray-500">Ningún archivo seleccionado</p>
                        </div>
                    </div>
                    <label for="comprobante" class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg cursor-pointer text-sm">⬆ Subir archivo</label>
                    <input type="file" id="comprobante" name="comprobante" accept=".pdf,.jpg,.jpeg,.png" class="hidden" required onchange="validarArchivo(this, 'nombre-comprobante')">
                </div>
            </div>
        </div>
       <!-- PASO 4: Pagos y comprobantes -->
        <div id="paso-4" class="paso hidden mt-8 pt-6 border-t">
            <h2 class="text-lg font-semibold text-[#073366] mb-4">Pagos y comprobantes</h2>

            <!-- Sub-pestañas internas -->
            <div class="flex border-b border-gray-200 mb-6 text-sm">
                <button type="button" onclick="verTabPago('pendientes')" id="subtab-pendientes"
                    class="pb-2 px-4 font-semibold text-blue-900 border-b-2 border-blue-900">
                    Cuotas pendientes
                </button>
                <button type="button" onclick="verTabPago('historial')" id="subtab-historial"
                    class="pb-2 px-4 font-medium text-gray-500 hover:text-gray-700">
                    Historial de pagos
                </button>
            </div>

            <!-- Tabla de cuotas pendientes -->
            <div id="bloque-pendientes">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="text-gray-500 border-b">
                                <th class="py-3 px-4">Concepto</th>
                                <th class="py-3 px-4">Monto</th>
                                <th class="py-3 px-4">Vencimiento</th>
                                <th class="py-3 px-4">Estado</th>
                                <th class="py-3 px-4 text-right">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td class="py-3 px-4 font-medium text-gray-800">Matrícula</td>
                                <td class="py-3 px-4 text-gray-700">S/ 150.00</td>
                                <td class="py-3 px-4 text-gray-600">15/05/2025</td>
                                <td class="py-3 px-4">
                                    <span class="px-3 py-1 text-xs font-medium bg-orange-100 text-orange-600 rounded-full">Pendiente</span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <button type="button" onclick="alert('Pago de Matrícula registrado')" class="px-4 py-1.5 bg-blue-600 text-white text-xs rounded-md hover:bg-blue-700">Pagar</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-medium text-gray-800">Pensión 1</td>
                                <td class="py-3 px-4 text-gray-700">S/ 300.00</td>
                                <td class="py-3 px-4 text-gray-600">25/05/2025</td>
                                <td class="py-3 px-4">
                                    <span class="px-3 py-1 text-xs font-medium bg-orange-100 text-orange-600 rounded-full">Pendiente</span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <button type="button" onclick="alert('Pago de Pensión 1 registrado')" class="px-4 py-1.5 bg-blue-600 text-white text-xs rounded-md hover:bg-blue-700">Pagar</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-medium text-gray-800">Pensión 2</td>
                                <td class="py-3 px-4 text-gray-700">S/ 300.00</td>
                                <td class="py-3 px-4 text-gray-600">25/06/2025</td>
                                <td class="py-3 px-4">
                                    <span class="px-3 py-1 text-xs font-medium bg-orange-100 text-orange-600 rounded-full">Pendiente</span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <button type="button" onclick="alert('Pago de Pensión 2 registrado')" class="px-4 py-1.5 bg-blue-600 text-white text-xs rounded-md hover:bg-blue-700">Pagar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Total y descarga de comprobante -->
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="text-base font-bold text-gray-800">
                        Total pendiente: <span class="ml-2 text-lg">S/ 750.00</span>
                    </div>

                    <div class="flex flex-col items-start md:items-end gap-2">
                        <div class="flex items-center gap-2 text-xs text-gray-500 max-w-xs">
                            <span class="text-xl">📄</span>
                            <p>Realiza el pago desde la plataforma o descarga el comprobante para pagar en el banco.</p>
                        </div>
                        <button type="button" onclick="window.print()" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-medium text-gray-700 hover:bg-gray-50">
                            Descargar comprobante
                        </button>
                    </div>
                </div>
            </div>

            <!-- Historial de pagos -->
            <div id="bloque-historial" class="hidden py-6 text-center text-gray-500 text-sm">
                Aún no se registran pagos realizados.
            </div>
        </div>
        <!-- PASO 5: Matrícula registrada -->
        <div id="paso-5" class="paso hidden mt-8 pt-8 border-t text-center">
            <div class="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-3xl shadow-md">
                ✓
            </div>

            <h2 class="text-2xl font-bold text-[#073366] mb-2">¡Matrícula registrada!</h2>
            <p class="text-gray-600 text-sm max-w-md mx-auto mb-6">
                La matrícula del estudiante ha sido registrada correctamente. Se ha enviado un correo con la confirmación y los siguientes pasos.
            </p>

            <!-- Tarjeta resumen del estudiante -->
            <div class="max-w-md mx-auto border border-gray-200 rounded-xl p-4 flex items-center gap-4 text-left mb-6 bg-gray-50">
                <img id="resumen-foto" src="https://ui-avatars.com/api/?name=Estudiante&background=0D8ABC&color=fff" 
                     alt="Foto alumno" class="w-16 h-16 rounded-full object-cover border">
                <div>
                    <h3 id="resumen-nombre" class="font-bold text-gray-800 text-base">Nombre del Alumno</h3>
                    <p id="resumen-grado" class="text-sm text-gray-600">Grado seleccionado</p>
                    <p class="text-xs text-gray-500 mt-1">N° de matrícula: <span class="font-semibold">2026-00123</span></p>
                </div>
            </div>

            <!-- Botones de la tarjeta -->
            <div class="flex justify-center gap-4">
                <button type="button" onclick="window.print()" 
                    class="px-6 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Ver comprobante
                </button>
                <button type="submit" 
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                    Ir al inicio
                </button>
            </div>
        </div>

        <!-- Botones inferiores -->
        <div class="flex justify-between mt-8 pt-4 border-t">
            <button type="button" id="btn-anterior" onclick="cambiarPaso(-1)" class="px-5 py-2 border rounded-lg text-gray-600">Cancelar</button>
            <button type="button" id="btn-siguiente" onclick="cambiarPaso(1)" class="px-6 py-2 bg-blue-600 text-white rounded-lg">Siguiente</button>
        </div>
    </form>
</div>

<script>
    let paso = 1;
    const total = 5;

    function cambiarPaso(direccion) {
        if (direccion === 1) {
            const inputs = document.querySelectorAll(`#paso-${paso} [required]`);
            for (let input of inputs) {
                if (!input.checkValidity()) return input.reportValidity();
            }
            if (paso === total) return document.getElementById('form-matricula').submit();
        } else if (paso === 1) {
            return window.location.href = "{{ route('matricula.index') }}";
        }

        paso += direccion;

        // Mostrar u ocultar bloques y actualizar pestañas
        for (let i = 1; i <= total; i++) {
            document.getElementById(`paso-${i}`).classList.toggle('hidden', i > paso);
            const tab = document.getElementById(`tab-${i}`);
            tab.className = i <= paso ? 'font-bold text-blue-600' : 'text-gray-400';
        }

        // Actualizar textos de botones
       document.getElementById('btn-anterior').textContent = paso === 1 ? 'Cancelar' : 'Anterior';
       document.getElementById('btn-siguiente').textContent = paso === total ? 'Finalizar matrícula' : 'Siguiente';

        if (direccion === 1) {
            document.getElementById(`paso-${paso}`).scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function validarArchivo(input, labelId) {
        const label = document.getElementById(labelId);
        const archivo = input.files[0];

        if (!archivo) return;
        if (archivo.size > 5 * 1024 * 1024) {
            alert('El archivo no debe superar los 5 MB.');
            input.value = '';
            label.textContent = 'Ningún archivo seleccionado';
            label.className = 'text-xs text-gray-500';
            return;
        }

        label.textContent = '✓ ' + archivo.name;
        label.className = 'text-xs text-green-600 font-medium';
    }
</script>
@endsection