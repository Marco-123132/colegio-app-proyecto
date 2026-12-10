@extends('layouts.main')
@section('subtitulo', 'Nuevo Prestamo')
@section('boton-crear')
    <a href="{{ route('pagos.index') }}" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-500">
        <i class="fa-solid fa-arrow-left"></i> Regresar
    </a>
@endsection
@section('contenido')
    <form action="{{ route('pagos.store') }}" method="post" class="grid grid-cols-4 gap-4">
        @csrf
        <div class="flex flex-col col-span-3">
            <label>Estudiante</label>
            <select name="cliente_id" class="border border-gray-300 rounded px-2 py-1">
                <option value="">Seleccione un estudiante</option>
                @foreach ($estudiantes as $estudiante)
                    <option value="{{ $estudiante->id }}" @if (old('estudiante_id') == $estudiante->id) selected @endif>
                        {{ $estudiante->nombre }}</option>
                @endforeach
            </select>
            @error('estudiante_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col">
            <label>Fecha Prestamo</label>
            <input type="date" name="fecha_prestamo" class="border border-gray-300 rounded px-2 py-1"
                value="{{ old('fecha_prestamo') }}" />
            @error('fecha_prestamo')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-span-4 grid grid-cols-4" x-data='{libros: @json($libros), libroSeleccionado: null, librosSeleccionados : [] }' x-init="console.log(libros)">
            <div class="flex flex-col col-span-3">
                <label>Libros</label>
                <select class="border border-gray-300 rounded px-2 py-1" x-model="libroSeleccionado">
                    <option value="">Seleccione un libro</option>
                    @foreach ($libros as $libro )
                        <option value="{{ $libro->id }}" @if (old('libro_id') == $libro->id) selected @endif>
                            {{ $libro->titulo }} - {{ $libro->autore->nombre }} - {{ $libro->categoria->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end justify-center">
                <button type="button" class="bg-blue-500 rounded px-3 py-1" x-on:click="librosSeleccionados.push(libros.find(l => l.id == libroSeleccionado)); console.log(librosSeleccionados)">Agregar</button>
            </div>
            <div class="col-span-4 mt-5">
                <table class="border border-gray-300 w-full">
                    <thead>
                        <tr>
                            <th class="border border-gray-300 px-2 py-1">Titulo</th>
                            <th class="border border-gray-300 px-2 py-1">Autor</th>
                            <th class="border border-gray-300 px-2 py-1">Categoria</th>
                            <th class="border border-gray-300 px-2 py-1">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(li,index) in librosSeleccionados" :key="li.id">
                            <tr>
                                <td class="border border-gray-300 px-2 py-1">
                                    <span x-text="li.titulo"></span>
                                </td>
                                <td class="border border-gray-300 px-2 py-1">
                                     <span x-text="li.autore.nombre"></span>
                                </td>
                                <td class="border border-gray-300 px-2 py-1">
                                    <span x-text="li.categoria.nombre"></span>
                                </td>
                                <td class="border border-gray-300 px-2 py-1">
                                    <button type="button" class="bg-red-500 rounded px-3 py-1"
                                        x-on:click="delete librosSeleccionados[index]">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>



        {{-- <div class="flex flex-col">
            <label>Titulo</label>
            <input type="text" name="titulo" class="border border-gray-300 rounded px-2 py-1" value="{{ old('titulo') }}"/>
            @error('titulo')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col">
            <label>Precio</label>
            <input type="text" name="precio" class="border border-gray-300 rounded px-2 py-1" value="{{ old('precio') }}"/>
            @error('precio')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col">
            <label>Codigo SBN</label>
            <input type="text" name="codigo_sbn" class="border border-gray-300 rounded px-2 py-1" value="{{ old('codigo_sbn') }}"/>
            @error('codigo_sbn')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col">
            <label>Fecha Publicación</label>
            <input type="date" name="fecha_publicacion" class="border border-gray-300 rounded px-2 py-1" value="{{ old('fecha_publicacion') }}"/>
            @error('fecha_publicacion')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col">
            <label>Categoria</label>
            <select name="categoria_id" class="border border-gray-300 rounded px-2 py-1">
                <option value="">Seleccione una categoria</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @if (old('categoria_id') == $categoria->id) selected @endif>{{ $categoria->nombre }}</option>
                @endforeach
            </select>
            @error('categoria_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col">
            <label>Autor</label>
            <select name="autore_id" class="border border-gray-300 rounded px-2 py-1">
                <option value="">Seleccione un autor</option>
                @foreach ($autores as $autore)
                    <option value="{{ $autore->id }}" @if (old('autore_id') == $autore->id) selected @endif>{{ $autore->nombre }}</option>
                @endforeach
            </select>
            @error('autore_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <button type="submit" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-500">
                Guardar
            </button>
        </div> --}}
    </form>
@endsection
