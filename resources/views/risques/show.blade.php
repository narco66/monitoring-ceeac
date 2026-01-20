<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Risque
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">RISQUES</div>
                        <div class="dashboard-title">Detail du risque</div>
                        <div class="dashboard-subtitle">Criticite, probabilite et mitigations associees.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Criticite: {{ $risque->criticite }}</span>
                        <span class="chip">Etat: {{ $risque->etat }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Element</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $risque->papElement?->code }} - {{ $risque->papElement?->libelle }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Categorie</div>
                            <div class="font-medium text-slate-800">{{ $risque->categorie }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Criticite</div>
                            <div class="font-medium text-slate-800">{{ $risque->criticite }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Probabilite</div>
                            <div class="font-medium text-slate-800">{{ $risque->probabilite }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Impact</div>
                            <div class="font-medium text-slate-800">{{ $risque->impact }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Etat</div>
                            <div class="font-medium text-slate-800">{{ $risque->etat }}</div>
                        </div>
                        <div class="sm:col-span-3">
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Libelle</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $risque->libelle }}</div>
                        </div>
                    </div>
                </div>

                <div class="panel overflow-hidden">
                    <div class="flex items-center justify-between px-6 pt-6">
                        <div class="text-sm font-semibold text-slate-700">Mitigations</div>
                        @can('risques.update')
                            <a href="{{ route('risques.edit', $risque) }}" class="text-sm text-blue-600">Editer risque</a>
                        @endcan
                    </div>

                    <table class="min-w-full divide-y divide-slate-200 mt-4">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Mesure</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Responsable</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Echeance</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Etat</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($risque->mitigations as $mitigation)
                                <tr>
                                    <td class="px-4 py-2">{{ $mitigation->mesure }}</td>
                                    <td class="px-4 py-2">{{ $mitigation->responsableStructure?->nom }}</td>
                                    <td class="px-4 py-2">{{ $mitigation->date_echeance }}</td>
                                    <td class="px-4 py-2">{{ $mitigation->etat }}</td>
                                    <td class="px-4 py-2 text-right">
                                        @can('risques.update')
                                            <form method="POST" action="{{ route('risques.mitigations.destroy', [$risque, $mitigation]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600">Supprimer</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">
                                        Aucune mitigation enregistree.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="pb-6"></div>
                </div>

                @can('risques.update')
                    <div class="panel p-6">
                        <div class="text-sm font-semibold text-slate-700 mb-4">Ajouter une mitigation</div>
                        <form method="POST" action="{{ route('risques.mitigations.store', $risque) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @csrf
                            <input type="hidden" name="risque_id" value="{{ $risque->id }}">
                            <div class="sm:col-span-2">
                                <label class="block text-sm text-gray-600">Mesure</label>
                                <input type="text" name="mesure" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Responsable</label>
                                <select name="responsable_structure_id" class="mt-1 block w-full rounded border-gray-300">
                                    @foreach ($structures as $structure)
                                        <option value="{{ $structure->id }}">{{ $structure->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Echeance</label>
                                <input type="date" name="date_echeance" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Etat</label>
                                <select name="etat" class="mt-1 block w-full rounded border-gray-300">
                                    <option value="PLANIFIEE">PLANIFIEE</option>
                                    <option value="EN_COURS">EN_COURS</option>
                                    <option value="REALISEE">REALISEE</option>
                                </select>
                            </div>
                            <div class="flex items-end justify-end sm:col-span-3">
                                <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Ajouter</button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
