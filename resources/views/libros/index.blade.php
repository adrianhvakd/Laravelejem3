@extends('layouts.template')

@section('title', 'Libros')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-semibold text-heading">
            Lista de Libros
        </h1>

        <a href="{{ route('libros.create') }}"
           class="bg-sky-500 rounded-2xl inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-fg-brand hover:opacity-90">
            Agregar libro
        </a>
    </div>

    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left text-body">
            <thead class="bg-neutral-secondary-soft border-b border-default">
                <tr>
                    <th class="px-6 py-3 font-medium">ID</th>
                    <th class="px-6 py-3 font-medium">Título</th>
                    <th class="px-6 py-3 font-medium">Autor</th>
                    <th class="px-6 py-3 font-medium">Año</th>
                    <th class="px-6 py-3 font-medium">Prestado</th>
                    <th class="px-6 py-3 font-medium text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($libros as $libro)
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <td class="px-6 py-4">
                            {{ $libro->id }}
                        </td>

                        <td class="px-6 py-4 font-medium text-heading">
                            {{ $libro->titulo }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $libro->autor }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $libro->anio }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $libro->prestado ? 'Sí' : 'No' }}
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('libros.edit', $libro->id) }}"
                                   class="px-3 py-1 text-sm font-medium text-white bg-green-500 rounded-xl hover:bg-green-600">
                                    Editar
                                </a>

                                <form action="{{ route('libros.destroy', $libro->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Eliminar este libro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-sm font-medium text-white bg-red-500 rounded-xl hover:bg-red-600">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No hay libros registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $libros -> links() }}
</div>
@endsection
