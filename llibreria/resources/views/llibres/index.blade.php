<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Els meus llibres
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('llibres.create') }}"
           class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">
            + Nou llibre
        </a>

        <table class="w-full mt-6 border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Títol</th>
                    <th class="border p-2">Autor</th>
                    <th class="border p-2">Any</th>
                    <th class="border p-2">Categoria</th>
                    <th class="border p-2">Accions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($llibres as $llibre)
                <tr>
                    <td class="border p-2">{{ $llibre->titol }}</td>
                    <td class="border p-2">{{ $llibre->autor }}</td>
                    <td class="border p-2">{{ $llibre->any_publicacio }}</td>
                    <td class="border p-2">{{ $llibre->categoria->nom }}</td>
                    <td class="border p-2 text-center">
                        <a href="{{ route('llibres.edit', $llibre) }}"
                           class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-500">
                            Editar
                        </a>
                        <form action="{{ route('llibres.destroy', $llibre) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('Segur que vols eliminar aquest llibre?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-black px-3 py-1 rounded hover:bg-red-600">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="border p-4 text-center text-gray-500">
                        No tens cap llibre encara.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6">
            <a href="{{ route('categories.index') }}" class="text-blue-600 underline">
                Gestionar categories
            </a>
        </div>
    </div>
</x-app-layout>