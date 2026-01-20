<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editer hypothese
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">HYPOTHESES</div>
                        <div class="dashboard-title">Editer une hypothese</div>
                        <div class="dashboard-subtitle">Mettez a jour la categorie, le statut et les responsables.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Categorie: {{ $hypothese->categorie ?? 'N/A' }}</span>
                        <span class="chip">Statut: {{ \App\Support\WorkflowState::label($hypothese->statut) }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('hypotheses.update', $hypothese) }}" class="panel p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Element PAP</label>
                        <select name="pap_element_id" class="mt-1 block w-full rounded border-gray-300">
                            @foreach ($elements as $element)
                                <option value="{{ $element->id }}" @selected(old('pap_element_id', $hypothese->pap_element_id) == $element->id)>
                                    {{ $element->code }} - {{ $element->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('pap_element_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Libelle</label>
                        <input type="text" name="libelle" value="{{ old('libelle', $hypothese->libelle) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('libelle') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" class="mt-1 block w-full rounded border-gray-300" rows="3">{{ old('description', $hypothese->description) }}</textarea>
                        @error('description') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Categorie</label>
                            <select name="categorie" class="mt-1 block w-full rounded border-gray-300">
                                <option value="">Non specifiee</option>
                                @foreach (['INSTITUTIONNEL','FINANCIER','OPERATIONNEL','TECHNIQUE','EXOGENE'] as $cat)
                                    <option value="{{ $cat }}" @selected(old('categorie', $hypothese->categorie) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('categorie') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <select name="statut" class="mt-1 block w-full rounded border-gray-300">
                                @foreach (\App\Support\WorkflowState::all() as $statut)
                                    <option value="{{ $statut }}" @selected(old('statut', $hypothese->statut) === $statut)>
                                        {{ \App\Support\WorkflowState::label($statut) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('statut') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Structure responsable</label>
                            <select name="responsable_structure_id" class="mt-1 block w-full rounded border-gray-300">
                                @foreach ($structures as $structure)
                                    <option value="{{ $structure->id }}" @selected(old('responsable_structure_id', $hypothese->responsable_structure_id) == $structure->id)>
                                        {{ $structure->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('responsable_structure_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Responsable operationnel</label>
                            <select name="responsable_user_id" class="mt-1 block w-full rounded border-gray-300">
                                <option value="">Non renseigne</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" @selected(old('responsable_user_id', $hypothese->responsable_user_id) == $u->id)>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('responsable_user_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('hypotheses.show', $hypothese) }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Mettre a jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
