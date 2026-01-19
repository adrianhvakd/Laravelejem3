<?php

use Livewire\Component;
use App\Models\Materia;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use RealRashid\SweetAlert\Facades\Alert;

new class extends Component {
    use WithPagination;
    public $search = '';
    #[Computed]
    public function materias()
    {
        if ($this->search) {
            return Materia::where('nombre', 'like', '%' . $this->search . '%')->paginate(5);
        }
        return Materia::paginate(5);
    }
    public function confirmarDelete($id)
    {
        $this->materiaId = $id;

        Alert::warning('¿Estás seguro?', 'Esta acción no se puede deshacer')->showConfirmButton('Sí, eliminar', '#3085d6')->showCancelButton('Cancelar', '#d33');
    }
    public function delete()
    {
        $materia = Materia::find($this->materiaId);
        $materia->delete();
        $this->showDeleteModal = false;
    }
};
?>

<div class="p-4">
    <h2 class="text-2xl font-bold text-red-500 mb-4">Hola mundo desde el componente</h2>
    <div class="relative overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">


        <form class="max-w-md mx-auto p-4">
            <label for="search" class="block mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.250ms="search" type="text" id="search" name="search"
                    class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Search" required />
            </div>
        </form>


        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        ID
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Nombre
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Semestre
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Aula
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($this->materias() as $materia)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $materia->id }}
                        </th>
                        <td class="px-6 py-4">
                            {{ $materia->nombre }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $materia->semestre }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $materia->aula }}
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="edit({{ $materia->id }})"
                                class="text-blue-600 hover:text-blue-900">Editar</button>
                            <button wire:click="confirmarDelete({{ $materia->id }})"
                                class="text-red-600 hover:text-red-900">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            No hay materias
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $this->materias->links() }}
    </div>
</div>
