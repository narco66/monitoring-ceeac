<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouveau document
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">GED</div>
                        <div class="dashboard-title">Nouveau document</div>
                        <div class="dashboard-subtitle">Ajoutez une preuve documentaire et liez-la aux elements PAP.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Statut: {{ \App\Support\WorkflowState::label(\App\Support\WorkflowState::DRAFT) }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="panel p-6 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Fichier</label>
                        <input type="file" name="fichier" class="mt-1 block w-full rounded border-gray-300">
                        @error('fichier') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type document</label>
                            <input type="text" name="type_document" value="{{ old('type_document', 'Rapport') }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('type_document') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Periode</label>
                            <input type="text" name="periode_ref" value="{{ old('periode_ref') }}" placeholder="2026-01 / 2026-T1 / 2026" class="mt-1 block w-full rounded border-gray-300">
                            @error('periode_ref') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Element PAP</label>
                            <select name="pap_element_id" class="mt-1 block w-full rounded border-gray-300">
                                <option value="">--</option>
                                @foreach ($elements as $element)
                                    <option value="{{ $element->id }}" @selected(old('pap_element_id') == $element->id)>
                                        {{ $element->code }} - {{ $element->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Indicateur</label>
                            <select name="indicateur_id" class="mt-1 block w-full rounded border-gray-300">
                                <option value="">--</option>
                                @foreach ($indicateurs as $indicateur)
                                    <option value="{{ $indicateur->id }}" @selected(old('indicateur_id') == $indicateur->id)>
                                        {{ $indicateur->libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @error('pap_element_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full rounded border-gray-300">{{ old('description') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('documents.index') }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
