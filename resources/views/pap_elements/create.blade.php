<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouvel element PAP
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('pap-elements.store') }}" class="bg-white shadow rounded p-6 space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Annee PAP</label>
                        <select name="annee_pap_id" class="mt-1 block w-full rounded border-gray-300">
                            @foreach ($annees as $annee)
                                <option value="{{ $annee->id }}" @selected(old('annee_pap_id') == $annee->id)>
                                    {{ $annee->annee }}
                                </option>
                            @endforeach
                        </select>
                        @error('annee_pap_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Niveau</label>
                        <select name="niveau" class="mt-1 block w-full rounded border-gray-300">
                            @foreach ($niveaux as $niveau)
                                <option value="{{ $niveau }}" @selected(old('niveau', request('niveau')) == $niveau)>{{ $niveau }}</option>
                            @endforeach
                        </select>
                        @error('niveau') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Parent</label>
                    <select name="parent_id" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Aucun</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected(old('parent_id') == $parent->id)>
                                {{ $parent->code }} - {{ $parent->libelle }}
                            </option>
                        @endforeach
                    </select>
                    <div class="text-xs text-gray-500 mt-1">Le parent depend du niveau choisi.</div>
                    @error('parent_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Code</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('code') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Statut</label>
                        <div class="mt-1 rounded border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700">
                            {{ \App\Support\WorkflowState::label(\App\Support\WorkflowState::DRAFT) }}
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Libelle</label>
                    <input type="text" name="libelle" value="{{ old('libelle') }}" class="mt-1 block w-full rounded border-gray-300">
                    @error('libelle') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded border-gray-300">{{ old('description') }}</textarea>
                    @error('description') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Structure responsable</label>
                        <select name="responsable_structure_id" class="mt-1 block w-full rounded border-gray-300">
                            @foreach ($structures as $structure)
                                <option value="{{ $structure->id }}" @selected(old('responsable_structure_id') == $structure->id)>
                                    {{ $structure->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('responsable_structure_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Responsable (utilisateur)</label>
                        <select name="responsable_user_id" class="mt-1 block w-full rounded border-gray-300">
                            <option value="">Non renseigne</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(old('responsable_user_id') == $user->id)>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('responsable_user_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ordre</label>
                        <input type="number" name="ordre" value="{{ old('ordre', 0) }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('ordre') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date debut prevue</label>
                        <input type="date" name="date_debut_prevue" value="{{ old('date_debut_prevue') }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('date_debut_prevue') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Date fin prevue</label>
                        <input type="date" name="date_fin_prevue" value="{{ old('date_fin_prevue') }}" class="mt-1 block w-full rounded border-gray-300">
                        @error('date_fin_prevue') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('pap-elements.index') }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
