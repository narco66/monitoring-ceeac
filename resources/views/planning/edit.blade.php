<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editer planning
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('planning.update', $planning) }}" class="bg-white shadow rounded p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700">Element PAP (Activite/Tache)</label>
                    <select name="pap_element_id" class="mt-1 block w-full rounded border-gray-300">
                        @foreach ($elements as $element)
                            <option value="{{ $element->id }}" @selected(old('pap_element_id', $planning->pap_element_id) == $element->id)>
                                {{ $element->code }} - {{ $element->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('pap_element_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date debut</label>
                        <input type="date" name="date_debut" value="{{ old('date_debut', $planning->date_debut) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('date_debut') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date fin</label>
                        <input type="date" name="date_fin" value="{{ old('date_fin', $planning->date_fin) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('date_fin') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Periode</label>
                        <select name="periode_type" class="mt-1 block w-full rounded border-gray-300">
                            <option value="">Selectionner</option>
                            @foreach (['JOUR', 'SEMAINE', 'MOIS', 'TRIMESTRE', 'ANNEE'] as $periode)
                                <option value="{{ $periode }}" @selected(old('periode_type', $planning->periode_type) === $periode)>{{ $periode }}</option>
                            @endforeach
                        </select>
                        @error('periode_type') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Reference periode</label>
                        <input type="text" name="periode_ref" value="{{ old('periode_ref', $planning->periode_ref) }}" placeholder="2026-01 / 2026-T1" class="mt-1 block w-full rounded border-gray-300">
                        @error('periode_ref') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Statut d'execution</label>
                        <select name="statut_execution" class="mt-1 block w-full rounded border-gray-300">
                            @foreach (['NON_DEMARREE', 'EN_COURS', 'ACHEVEE', 'SUSPENDUE'] as $statut)
                                <option value="{{ $statut }}" @selected(old('statut_execution', $planning->statut_execution) === $statut)>{{ $statut }}</option>
                            @endforeach
                        </select>
                        @error('statut_execution') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Progression (%)</label>
                        <input type="number" name="progression" value="{{ old('progression', $planning->progression) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('progression') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div class="flex items-center">
                        <label class="inline-flex items-center mt-6">
                            <input type="checkbox" name="jalon" value="1" class="rounded border-gray-300" @checked(old('jalon', $planning->jalon))>
                            <span class="ml-2 text-sm text-gray-700">Jalon</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('planning.show', $planning) }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
