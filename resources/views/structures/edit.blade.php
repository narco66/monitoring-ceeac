<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editer structure
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">Referentiel institutionnel</div>
                        <div class="dashboard-title">Editer une structure</div>
                        <div class="dashboard-subtitle">Mettez a jour les informations administratives de la structure.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">{{ $structure->type }}</span>
                        @if ($structure->code)
                            <span class="chip">Code: {{ $structure->code }}</span>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('structures.update', $structure) }}" class="panel p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nom</label>
                            <input type="text" name="nom" value="{{ old('nom', $structure->nom) }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('nom') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type</label>
                            <input type="text" name="type" value="{{ old('type', $structure->type) }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('type') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Code</label>
                            <input type="text" name="code" value="{{ old('code', $structure->code) }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('code') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Parent</label>
                            <select name="parent_id" class="mt-1 block w-full rounded border-gray-300">
                                <option value="">Aucun</option>
                                @foreach ($parents as $parent)
                                    <option value="{{ $parent->id }}" @selected(old('parent_id', $structure->parent_id) == $parent->id)>{{ $parent->nom }}</option>
                                @endforeach
                            </select>
                            @error('parent_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('structures.show', $structure) }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Mettre a jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
