<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Budget
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">BUDGETS & FINANCES</div>
                        <div class="dashboard-title">Detail budget</div>
                        <div class="dashboard-subtitle">Suivi des executions, justificatifs et ecarts.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Statut: {{ \App\Support\WorkflowState::label($budgetLigne->statut) }}</span>
                        <span class="chip">Annee: {{ $budgetLigne->annee }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Element PAP</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $budgetLigne->papElement?->code }} - {{ $budgetLigne->papElement?->libelle }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Budget total</div>
                            <div class="text-lg font-semibold text-slate-900">{{ number_format($budgetLigne->budget_total, 2, '.', ' ') }} {{ $budgetLigne->devise }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Taux d execution</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $taux !== null ? $taux . ' %' : 'ND' }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Statut</div>
                            <div class="font-medium text-slate-800">{{ \App\Support\WorkflowState::label($budgetLigne->statut) }}</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">CEEAC</div>
                            <div class="font-medium text-slate-800">{{ number_format($budgetLigne->budget_ceeac, 2, '.', ' ') }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Partenaires</div>
                            <div class="font-medium text-slate-800">{{ number_format($budgetLigne->budget_partenaires, 2, '.', ' ') }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Annee</div>
                            <div class="font-medium text-slate-800">{{ $budgetLigne->annee }}</div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="kpi-card">
                        <div class="kpi-label">Total prevision</div>
                        <div class="kpi-value">{{ number_format($totaux['prevision'], 2, '.', ' ') }}</div>
                        <div class="kpi-accent"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-label">Total engagement</div>
                        <div class="kpi-value">{{ number_format($totaux['engagement'], 2, '.', ' ') }}</div>
                        <div class="kpi-accent"></div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-label">Total decaissement</div>
                        <div class="kpi-value">{{ number_format($totaux['decaissement'], 2, '.', ' ') }}</div>
                        <div class="kpi-accent"></div>
                    </div>
                </div>

                @php
                    $etatWorkflow = \App\Support\WorkflowState::normalize($budgetLigne->statut);
                @endphp
                <div class="panel p-6 space-y-3">
                    <div class="text-sm font-semibold text-slate-700">Workflow</div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::SUBMITTED))
                            <form method="POST" action="{{ route('budgets.submit', $budgetLigne) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Soumettre</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::IN_REVIEW))
                            <form method="POST" action="{{ route('budgets.review', $budgetLigne) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-amber-500 text-white text-sm">Mettre en revue</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::VALIDATED))
                            <form method="POST" action="{{ route('budgets.validate', $budgetLigne) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-emerald-600 text-white text-sm">Valider</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::LOCKED))
                            <form method="POST" action="{{ route('budgets.lock', $budgetLigne) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-slate-800 text-white text-sm">Verrouiller</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFIED))
                            <form method="POST" action="{{ route('budgets.rectify.validate', $budgetLigne) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-indigo-600 text-white text-sm">Valider rectification</button>
                            </form>
                        @endif
                    </div>

                    @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFICATION_REQUESTED))
                        <form method="POST" action="{{ route('budgets.rectify', $budgetLigne) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="justification" required placeholder="Justification obligatoire" class="flex-1 rounded border-slate-300 text-sm">
                            <input type="text" name="commentaire" placeholder="Commentaire (optionnel)" class="flex-1 rounded border-slate-300 text-sm">
                            <button type="submit" class="px-3 py-2 rounded bg-rose-600 text-white text-sm">Demander rectification</button>
                        </form>
                    @endif
                </div>

                <div class="panel p-4 flex flex-wrap items-center gap-2">
                    @can('budgets.update')
                        <a href="{{ route('budgets.edit', $budgetLigne) }}" class="px-4 py-2 bg-slate-900 text-white rounded">Editer</a>
                    @endcan
                </div>

                <div class="panel p-6">
                    <div class="text-sm font-semibold text-slate-700 mb-2">Ecart budgetaire</div>
                    <div class="text-sm text-slate-600">
                        {{ number_format($budgetLigne->budget_total - $totaux['decaissement'], 2, '.', ' ') }} {{ $budgetLigne->devise }}
                    </div>
                </div>

                <div class="panel overflow-hidden">
                    <div class="flex items-center justify-between px-6 pt-6">
                        <div class="text-sm font-semibold text-slate-700">Executions</div>
                        @can('budgets.update')
                            <a href="{{ route('budgets.edit', $budgetLigne) }}" class="text-sm text-blue-600">Editer budget</a>
                        @endcan
                    </div>

                    <table class="min-w-full divide-y divide-slate-200 mt-4">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Type</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Periode</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-slate-500 uppercase">Montant</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Piece</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-slate-500 uppercase">Justificatifs</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-slate-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($budgetLigne->executions as $execution)
                                <tr>
                                    <td class="px-4 py-2">{{ $execution->type }}</td>
                                    <td class="px-4 py-2">{{ $execution->periode_ref }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($execution->montant, 2, '.', ' ') }}</td>
                                    <td class="px-4 py-2">{{ $execution->reference_piece }}</td>
                                    <td class="px-4 py-2">
                                        @php
                                            $docs = $budgetLigne->papElement?->documentLiens
                                                ? $budgetLigne->papElement->documentLiens->where('periode_ref', $execution->periode_ref)
                                                : collect();
                                        @endphp
                                        @if ($docs->isEmpty())
                                            <span class="inline-flex items-center px-2 py-1 text-xs rounded bg-red-100 text-red-700">Manquant</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 text-xs rounded bg-green-100 text-green-700">OK</span>
                                            <ul class="text-xs text-slate-600 list-disc pl-4 mt-1">
                                                @foreach ($docs as $doc)
                                                    <li>
                                                        <a href="{{ route('documents.show', $doc->document) }}" class="text-blue-600">{{ $doc->document?->nom }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-right">
                                        @can('budgets.update')
                                            <form method="POST" action="{{ route('budgets.executions.destroy', [$budgetLigne, $execution]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600">Supprimer</button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">
                                        Aucune execution enregistree.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="pb-6"></div>
                </div>

                @can('budgets.update')
                    <div class="panel p-6">
                        <div class="text-sm font-semibold text-slate-700 mb-4">Ajouter une execution</div>
                        <form method="POST" action="{{ route('budgets.executions.store', $budgetLigne) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @csrf
                            <input type="hidden" name="budget_ligne_id" value="{{ $budgetLigne->id }}">
                            <div>
                                <label class="block text-sm text-gray-600">Type</label>
                                <select name="type" class="mt-1 block w-full rounded border-gray-300">
                                    <option value="PREVISION">PREVISION</option>
                                    <option value="ENGAGEMENT">ENGAGEMENT</option>
                                    <option value="DECAISSEMENT">DECAISSEMENT</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Periode</label>
                                <input type="text" name="periode_ref" placeholder="2026-01 / 2026-T1 / 2026" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Montant</label>
                                <input type="number" step="0.01" name="montant" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Reference piece</label>
                                <input type="text" name="reference_piece" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div class="flex items-end justify-end sm:col-span-2">
                                <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Ajouter</button>
                            </div>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
