@extends('layouts.template')

@section('title', 'Editar libro')

@section('content')

<div class="container mx-auto p-6">
    <form method="POST"
          action="{{ route('libros.update', $libro->id) }}"
          class="max-w-sm mx-auto">
        @csrf
        @method('PUT')

        <div class="mb-5">
            <label for="titulo" class="block mb-2.5 text-sm font-medium text-heading">
                Título
            </label>
            <input type="text"
                   id="titulo"
                   name="titulo"
                   value="{{ old('titulo', $libro->titulo) }}"
                   class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs"
                   required>
        </div>

        <div class="mb-5">
            <label for="autor" class="block mb-2.5 text-sm font-medium text-heading">
                Autor
            </label>
            <input type="text"
                   id="autor"
                   name="autor"
                   value="{{ old('autor', $libro->autor) }}"
                   class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs"
                   required>
        </div>

        <div class="mb-5">
            <label for="anio" class="block mb-2.5 text-sm font-medium text-heading">
                Año de publicación
            </label>
            <input type="number"
                   id="anio"
                   name="anio"
                   value="{{ old('anio', $libro->anio) }}"
                   class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs"
                   required>
        </div>

        <div class="mb-5">
            <label for="prestado" class="block mb-2.5 text-sm font-medium text-heading">
                Prestado
            </label>
            <select id="prestado"
                    name="prestado"
                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs"
                    required>
                <option value="0" {{ old('prestado', $libro->prestado) == 0 ? 'selected' : '' }}>
                    No
                </option>
                <option value="1" {{ old('prestado', $libro->prestado) == 1 ? 'selected' : '' }}>
                    Sí
                </option>
            </select>
        </div>

        <button type="submit"
                class="text-white bg-sky-500 hover:bg-sky-600 focus:ring-4 focus:ring-sky-300 shadow-xs font-medium rounded-xl text-sm px-4 py-2.5">
            Actualizar
        </button>
    </form>
</div>

@endsection
