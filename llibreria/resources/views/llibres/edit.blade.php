<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar llibre
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4">

        @if($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('llibres.update', $llibre) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium mb-1">Títol *</label>
                <input type="text" name="titol" value="{{ old('titol', $llibre->titol) }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Autor *</label>
                <input type="text" name="autor" value="{{ old('autor', $llibre->autor) }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Any de publicació</label>
                <input type="number" name="any_publicacio"
                       value="{{ old('any_publicacio', $llibre->any_publicacio) }}"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1">Categoria *</label>
                <select name="categoria_id" class="w-full border rounded px-3 py-2">
                    <option value="">-- Selecciona una categoria --</option>
                    @foreach($categories as $categoria)
                        <option value="{{ $categoria->id }}"
                            {{ old('categoria_id', $llibre->categoria_id) == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-yellow-500 text-black px-4 py-2 rounded hover:bg-yellow-600">
                    Actualitzar
                </button>
                <a href="{{ route('llibres.index') }}"
                   class="bg-gray-400 text-black px-4 py-2 rounded hover:bg-gray-500">
                    Cancel·lar
                </a>
            </div>
        </form>
    </div>
</x-app-layout>