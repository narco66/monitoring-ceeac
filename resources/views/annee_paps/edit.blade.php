<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editer annee PAP
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('annee-paps.update', $anneePap) }}" class="bg-white shadow rounded p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700">Annee</label>
                    <input type="number" name="annee" value="{{ old('annee', $anneePap->annee) }}" class="mt-1 block w-full rounded border-gray-300">
                    @error('annee') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date debut</label>
                        <input type="date" name="date_debut" value="{{ old('date_debut', optional($anneePap->date_debut)->format('Y-m-d')) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('date_debut') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date fin</label>
                        <input type="date" name="date_fin" value="{{ old('date_fin', optional($anneePap->date_fin)->format('Y-m-d')) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('date_fin') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Statut</label>
                    <select name="statut" class="mt-1 block w-full rounded border-gray-300">
                        <option value="OUVERTE" @selected(old('statut', $anneePap->statut) === 'OUVERTE')>OUVERTE</option>
                        <option value="CLOTUREE" @selected(old('statut', $anneePap->statut) === 'CLOTUREE')>CLOTUREE</option>
                        <option value="ARCHIVEE" @selected(old('statut', $anneePap->statut) === 'ARCHIVEE')>ARCHIVEE</option>
                    </select>
                    @error('statut') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('annee-paps.show', $anneePap) }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Mettre a jour</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
