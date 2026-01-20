<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Indicateur
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">INDICATEURS</div>
                        <div class="dashboard-title">Indicateur {{ $indicateur->code }}</div>
                        <div class="dashboard-subtitle">Suivi, valeurs et justificatifs associes.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Periodicite: {{ $indicateur->periodicite }}</span>
                        <span class="chip">Statut: {{ \App\Support\WorkflowState::label($indicateur->statut) }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Code</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $indicateur->code }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Periodicite</div>
                            <div class="font-medium text-slate-800">{{ $indicateur->periodicite }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Unite</div>
                            <div class="font-medium text-slate-800">{{ $indicateur->unite }}</div>
                        </div>
                        <div class="sm:col-span-3">
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Libelle</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $indicateur->libelle }}</div>
                        </div>
                        <div class="sm:col-span-3">
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Source de verification</div>
                            <div class="text-slate-700">{{ $indicateur->source_verification }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Element PAP</div>
                            <div class="font-medium text-slate-800">{{ $indicateur->papElement?->code }} - {{ $indicateur->papElement?->libelle }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Structure</div>
                            <div class="font-medium text-slate-800">{{ $indicateur->responsableStructure?->nom }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Taux de realisation</div>
                            <div class="font-medium text-slate-800">{{ $taux !== null ? $taux . ' %' : 'ND' }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Statut</div>
                            <div class="font-medium text-slate-800">{{ \App\Support\WorkflowState::label($indicateur->statut) }}</div>
                        </div>
                    </div>
                </div>

                @php
                    $etatWorkflow = \App\Support\WorkflowState::normalize($indicateur->statut);
                @endphp
                <div class="panel p-6 space-y-3">
                    <div class="text-sm font-semibold text-slate-700">Workflow</div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::SUBMITTED))
                            <form method="POST" action="{{ route('indicateurs.submit', $indicateur) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Soumettre</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::IN_REVIEW))
                            <form method="POST" action="{{ route('indicateurs.review', $indicateur) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-amber-500 text-white text-sm">Mettre en revue</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::VALIDATED))
                            <form method="POST" action="{{ route('indicateurs.validate', $indicateur) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-emerald-600 text-white text-sm">Valider</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::LOCKED))
                            <form method="POST" action="{{ route('indicateurs.lock', $indicateur) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-slate-800 text-white text-sm">Verrouiller</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFIED))
                            <form method="POST" action="{{ route('indicateurs.rectify.validate', $indicateur) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-indigo-600 text-white text-sm">Valider rectification</button>
                            </form>
                        @endif
                    </div>

                    @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFICATION_REQUESTED))
                        <form method="POST" action="{{ route('indicateurs.rectify', $indicateur) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="justification" required placeholder="Justification obligatoire" class="flex-1 rounded border-slate-300 text-sm">
                            <input type="text" name="commentaire" placeholder="Commentaire (optionnel)" class="flex-1 rounded border-slate-300 text-sm">
                            <button type="submit" class="px-3 py-2 rounded bg-rose-600 text-white text-sm">Demander rectification</button>
                        </form>
                    @endif
                </div>

                <div class="panel p-4 flex flex-wrap items-center gap-2">
                    @can('indicateurs.update')
                        <a href="{{ route('indicateurs.edit', $indicateur) }}" class="px-4 py-2 bg-slate-900 text-white rounded">Editer</a>
                    @endcan
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="kpi-card">
                        <div class="kpi-label">Baseline N-1</div>
                        <div class="kpi-value">{{ $baseline?->valeur ?? 'ND' }}</div>
                        <div class="kpi-accent"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-label">Cible N</div>
                        <div class="kpi-value">{{ $cible?->valeur ?? 'ND' }}</div>
                        <div class="kpi-accent"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-label">Derniere realisation</div>
                        <div class="kpi-value">{{ $realisation?->valeur ?? 'ND' }}</div>
                        <div class="text-xs text-slate-500">{{ $realisation?->periode_ref }}</div>
                        <div class="kpi-accent"></div>
                    </div>
                </div>

                <div class="panel overflow-hidden">
                    <div class="flex items-center justify-between px-6 pt-6">
                        <div class="text-sm font-semibold text-slate-700">Valeurs</div>
                        @can('indicateurs.update')
                            <a href="{{ route('indicateurs.edit', $indicateur) }}" class="text-sm text-blue-600">Editer indicateur</a>
                        @endcan
                    </div>

                    <table class="min-w-full divide-y divide-slate-200 mt-4">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Type</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Periode</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Valeur</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Statut</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Justificatifs</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($indicateur->valeurs as $valeur)
                                <tr>
                                    <td class="px-4 py-2">{{ $valeur->type_valeur }}</td>
                                    <td class="px-4 py-2">{{ $valeur->periode_ref }}</td>
                                    <td class="px-4 py-2">{{ $valeur->valeur }}</td>
                                    <td class="px-4 py-2">{{ \App\Support\WorkflowState::label($valeur->statut_validation) }}</td>
                                    <td class="px-4 py-2">
                                        @if ($valeur->type_valeur === 'REALISATION')
                                            @php
                                                $docs = $indicateur->documentLiens->where('periode_ref', $valeur->periode_ref);
                                            @endphp
                                            @if ($docs->isEmpty())
                                                <span class="text-xs text-slate-500">Aucun justificatif</span>
                                            @else
                                                <ul class="text-xs text-slate-600 list-disc pl-4">
                                                    @foreach ($docs as $doc)
                                                        <li>
                                                            <a href="{{ route('documents.show', $doc->document) }}" class="text-blue-600">{{ $doc->document?->nom }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @else
                                            <span class="text-xs text-slate-400">--</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-right space-x-2">
                                        @can('indicateurs.update')
                                            <form method="POST" action="{{ route('indicateurs.valeurs.destroy', [$indicateur, $valeur]) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600">Supprimer</button>
                                            </form>
                                        @endcan
                                        @can('indicateurs.validate')
                                            <form method="POST" action="{{ route('indicateurs.valeurs.validate', [$indicateur, $valeur]) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-green-600">Valider</button>
                                            </form>
                                            <form method="POST" action="{{ route('indicateurs.valeurs.lock', [$indicateur, $valeur]) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-slate-700">Verrouiller</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">
                                        Aucune valeur enregistree.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="pb-6"></div>
                </div>

                <div class="panel p-6">
                    <div class="text-sm font-semibold text-slate-700 mb-2">Justificatifs GED</div>
                    @if ($indicateur->documentLiens->isEmpty())
                        <div class="text-sm text-slate-500">Aucun document lie.</div>
                    @else
                        <ul class="list-disc pl-6 text-sm text-slate-600">
                            @foreach ($indicateur->documentLiens as $lien)
                                <li>
                                    {{ $lien->document?->nom }} ({{ $lien->document?->type_document }})
                                    @if ($lien->periode_ref)
                                        - Periode {{ $lien->periode_ref }}
                                    @endif
                                    <a href="{{ route('documents.show', $lien->document) }}" class="text-blue-600 ml-2">Voir</a>
                                    <a href="{{ route('documents.download', $lien->document) }}" class="text-slate-700 ml-2">Telecharger</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @can('indicateurs.update')
                    <div class="panel p-6">
                        <div class="text-sm font-semibold text-slate-700 mb-4">Ajouter une valeur</div>
                        <form method="POST" action="{{ route('indicateurs.valeurs.store', $indicateur) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @csrf
                            <input type="hidden" name="indicateur_id" value="{{ $indicateur->id }}">
                            <div>
                                <label class="block text-sm text-gray-600">Type</label>
                                <select name="type_valeur" class="mt-1 block w-full rounded border-gray-300">
                                    <option value="BASELINE_N_1">BASELINE_N_1</option>
                                    <option value="CIBLE_N">CIBLE_N</option>
                                    <option value="REALISATION">REALISATION</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Periode type</label>
                                <select name="periode_type" class="mt-1 block w-full rounded border-gray-300">
                                    <option value="">--</option>
                                    <option value="MOIS">MOIS</option>
                                    <option value="TRIMESTRE">TRIMESTRE</option>
                                    <option value="ANNEE">ANNEE</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Periode</label>
                                <input type="text" name="periode_ref" placeholder="2026-01 / 2026-T1 / 2026" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Valeur</label>
                                <input type="text" name="valeur" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Valeur numerique (optionnel)</label>
                                <input type="number" step="0.0001" name="valeur_numerique" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm text-gray-600">Commentaire</label>
                                <input type="text" name="commentaire" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div class="flex items-end justify-end">
                                <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Ajouter</button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
