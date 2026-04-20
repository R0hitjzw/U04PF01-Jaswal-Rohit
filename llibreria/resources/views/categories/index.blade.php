<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Categories
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4">

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('categories.create') }}"
           class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">
            + Nova categoria
        </a>

        <table class="w-full mt-6 border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">Nom</th>
                    <th class="border p-2">Accions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $categoria)
                <tr>
                    <td class="border p-2">{{ $categoria->nom }}</td>
                    <td class="border p-2 text-center">
                        <a href="{{ route('categories.edit', $categoria) }}"
                           class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-500">
                            Editar
                        </a>
                        <form action="{{ route('categories.destroy', $categoria) }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('Segur que vols eliminar aquesta categoria?')">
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
                    <td colspan="2" class="border p-4 text-center text-gray-500">
                        No hi ha categories encara.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6">
            <a href="{{ route('llibres.index') }}" class="text-blue-600 underline">
                ← Tornar als llibres
            </a>
        </div>
    </div>
</x-app-layout>