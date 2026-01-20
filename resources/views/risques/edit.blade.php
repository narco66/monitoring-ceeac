<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editer risque
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">RISQUES</div>
                        <div class="dashboard-title">Editer un risque</div>
                        <div class="dashboard-subtitle">Mettez a jour les informations de criticite et de suivi.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Criticite: {{ $risque->criticite }}</span>
                        <span class="chip">Etat: {{ $risque->etat }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('risques.update', $risque) }}" class="panel p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Element PAP</label>
                        <select name="pap_element_id" class="mt-1 block w-full rounded border-gray-300">
                            @foreach ($elements as $element)
                                <option value="{{ $element->id }}" @selected(old('pap_element_id', $risque->pap_element_id) == $element->id)>
                                    {{ $element->code }} - {{ $element->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('pap_element_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Libelle</label>
                        <input type="text" name="libelle" value="{{ old('libelle', $risque->libelle) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('libelle') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Categorie</label>
                            <select name="categorie" class="mt-1 block w-full rounded border-gray-300">
                                @foreach (['INSTITUTIONNEL','FINANCIER','OPERATIONNEL','TECHNIQUE','EXOGENE'] as $cat)
                                    <option value="{{ $cat }}" @selected(old('categorie', $risque->categorie) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('categorie') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Probabilite</label>
                            <select name="probabilite" class="mt-1 block w-full rounded border-gray-300">
                                @foreach (['FAIBLE','MOYENNE','ELEVEE'] as $prob)
                                    <option value="{{ $prob }}" @selected(old('probabilite', $risque->probabilite) === $prob)>{{ $prob }}</option>
                                @endforeach
                            </select>
                            @error('probabilite') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Impact</label>
                            <select name="impact" class="mt-1 block w-full rounded border-gray-300">
                                @foreach (['FAIBLE','MOYEN','ELEVE'] as $imp)
                                    <option value="{{ $imp }}" @selected(old('impact', $risque->impact) === $imp)>{{ $imp }}</option>
                                @endforeach
                            </select>
                            @error('impact') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Criticite</label>
                            <select name="criticite" class="mt-1 block w-full rounded border-gray-300">
                                @foreach (['FAIBLE','MOYENNE','CRITIQUE'] as $crit)
                                    <option value="{{ $crit }}" @selected(old('criticite', $risque->criticite) === $crit)>{{ $crit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Etat</label>
                            <select name="etat" class="mt-1 block w-full rounded border-gray-300">
                                @foreach (['OUVERT','SOUS_CONTROLE','CRITIQUE','CLOTURE'] as $etat)
                                    <option value="{{ $etat }}" @selected(old('etat', $risque->etat) === $etat)>{{ $etat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('risques.show', $risque) }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Mettre a jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
