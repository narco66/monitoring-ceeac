<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editer indicateur
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">INDICATEURS</div>
                        <div class="dashboard-title">Editer {{ $indicateur->code }}</div>
                        <div class="dashboard-subtitle">Mettez a jour les parametres de l'indicateur.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Periodicite: {{ $indicateur->periodicite }}</span>
                        <span class="chip">Statut: {{ \App\Support\WorkflowState::label($indicateur->statut) }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('indicateurs.update', $indicateur) }}" class="panel p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Element PAP</label>
                        <select name="pap_element_id" class="mt-1 block w-full rounded border-gray-300">
                            @foreach ($elements as $element)
                                <option value="{{ $element->id }}" @selected(old('pap_element_id', $indicateur->pap_element_id) == $element->id)>
                                    {{ $element->code }} - {{ $element->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('pap_element_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Code</label>
                            <input type="text" name="code" value="{{ old('code', $indicateur->code) }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('code') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Unite</label>
                            <input type="text" name="unite" value="{{ old('unite', $indicateur->unite) }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('unite') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Libelle</label>
                        <input type="text" name="libelle" value="{{ old('libelle', $indicateur->libelle) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('libelle') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Formule</label>
                        <input type="text" name="formule" value="{{ old('formule', $indicateur->formule) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('formule') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Periodicite</label>
                            <select name="periodicite" class="mt-1 block w-full rounded border-gray-300">
                                @foreach (['MENSUEL','TRIMESTRIEL','SEMESTRIEL','ANNUEL'] as $per)
                                    <option value="{{ $per }}" @selected(old('periodicite', $indicateur->periodicite) === $per)>{{ $per }}</option>
                                @endforeach
                            </select>
                            @error('periodicite') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Structure responsable</label>
                            <select name="responsable_structure_id" class="mt-1 block w-full rounded border-gray-300">
                                @foreach ($structures as $structure)
                                    <option value="{{ $structure->id }}" @selected(old('responsable_structure_id', $indicateur->responsable_structure_id) == $structure->id)>
                                        {{ $structure->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('responsable_structure_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Source de verification</label>
                        <textarea name="source_verification" rows="3" class="mt-1 block w-full rounded border-gray-300">{{ old('source_verification', $indicateur->source_verification) }}</textarea>
                        @error('source_verification') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Responsable (utilisateur)</label>
                        <select name="responsable_user_id" class="mt-1 block w-full rounded border-gray-300">
                            <option value="">Non renseigne</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(old('responsable_user_id', $indicateur->responsable_user_id) == $user->id)>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('responsable_user_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('indicateurs.show', $indicateur) }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Mettre a jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
