<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouvelle structure
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('structures.store') }}" class="bg-white shadow rounded p-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" class="mt-1 block w-full rounded border-gray-300">
                    @error('nom') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type</label>
                        <input type="text" name="type" value="{{ old('type') }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('type') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Code</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('code') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Parent</label>
                    <select name="parent_id" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Aucun</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected(old('parent_id') == $parent->id)>{{ $parent->nom }}</option>
                        @endforeach
                    </select>
                    @error('parent_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('structures.index') }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
