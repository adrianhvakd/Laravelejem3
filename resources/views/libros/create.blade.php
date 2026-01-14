@extends('layouts.template')

@section('title', 'Crear libro')

@section('content')

<div class="container mx-auto p-6">
    <form method="POST" action="{{ route('libros.store') }}" class="max-w-sm mx-auto">
        @csrf

        <div class="mb-5">
            <label for="titulo" class="block mb-2.5 text-sm font-medium text-heading">
                Título
            </label>
            <input type="text"
                   id="titulo"
                   name="titulo"
                   class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                   placeholder="Título del libro"
                   required />
        </div>

        <div class="mb-5">
            <label for="autor" class="block mb-2.5 text-sm font-medium text-heading">
                Autor
            </label>
            <input type="text"
                   id="autor"
                   name="autor"
                   class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                   placeholder="Nombre del autor"
                   required />
        </div>

        <div class="mb-5">
            <label for="anio" class="block mb-2.5 text-sm font-medium text-heading">
                Año de publicación
            </label>
            <input type="number"
                   id="anio"
                   name="anio"
                   class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                   placeholder="Año de publicación"
                   required />
        </div>

        <div class="mb-5">
            <label for="prestado" class="block mb-2.5 text-sm font-medium text-heading">
                Prestado
            </label>
            <select id="prestado"
                    name="prestado"
                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs"
                    required>
                <option value="0">No</option>
                <option value="1">Sí</option>
            </select>
        </div>

        <button type="submit"
                class="text-white bg-sky-500 box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-xl text-sm px-4 py-2.5 focus:outline-none">
            Enviar
        </button>
    </form>
</div>

@endsection
