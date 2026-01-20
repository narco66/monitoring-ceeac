<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Element PAP
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">PILOTAGE PAP</div>
                        <div class="dashboard-title">Element {{ $papElement->code }}</div>
                        <div class="dashboard-subtitle">Detail, rattachements et justificatifs GED.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Niveau: {{ $papElement->niveau }}</span>
                        <span class="chip">Annee: {{ $papElement->anneePap?->annee }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Code</div>
                            <div class="text-2xl font-semibold text-slate-900">{{ $papElement->code }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Niveau</div>
                            <div class="font-medium text-slate-800">{{ $papElement->niveau }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Statut</div>
                            <div class="font-medium text-slate-800">{{ \App\Support\WorkflowState::label($papElement->statut) }}</div>
                        </div>
                        <div class="sm:col-span-3">
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Libelle</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $papElement->libelle }}</div>
                        </div>
                        <div class="sm:col-span-3">
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Description</div>
                            <div class="text-slate-700">{{ $papElement->description }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Annee PAP</div>
                            <div class="font-medium text-slate-800">{{ $papElement->anneePap?->annee }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Structure</div>
                            <div class="font-medium text-slate-800">{{ $papElement->responsableStructure?->nom }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Parent</div>
                            <div class="font-medium text-slate-800">{{ $papElement->parent?->code }} {{ $papElement->parent?->libelle }}</div>
                        </div>
                    </div>
                </div>

                @if ($papElement->children->isNotEmpty())
                    <div class="panel p-6">
                        <div class="text-sm font-semibold text-slate-700 mb-2">Enfants directs</div>
                        <ul class="list-disc pl-6 text-sm text-slate-600">
                            @foreach ($papElement->children as $child)
                                <li>{{ $child->code }} - {{ $child->libelle }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="panel p-6">
                    <div class="text-sm font-semibold text-slate-700 mb-2">Justificatifs GED</div>
                    @if ($papElement->documentLiens->isEmpty())
                        <div class="text-sm text-slate-500">Aucun document lie.</div>
                    @else
                        <ul class="list-disc pl-6 text-sm text-slate-600 space-y-1">
                            @foreach ($papElement->documentLiens as $lien)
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

                @php
                    $etatWorkflow = \App\Support\WorkflowState::normalize($papElement->statut);
                @endphp
                <div class="panel p-6 space-y-3">
                    <div class="text-sm font-semibold text-slate-700">Workflow</div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::SUBMITTED))
                            <form method="POST" action="{{ route('pap-elements.submit', $papElement) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Soumettre</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::IN_REVIEW))
                            <form method="POST" action="{{ route('pap-elements.review', $papElement) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-amber-500 text-white text-sm">Mettre en revue</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::VALIDATED))
                            <form method="POST" action="{{ route('pap-elements.validate', $papElement) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-emerald-600 text-white text-sm">Valider</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::LOCKED))
                            <form method="POST" action="{{ route('pap-elements.lock', $papElement) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-slate-800 text-white text-sm">Verrouiller</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFIED))
                            <form method="POST" action="{{ route('pap-elements.rectify.validate', $papElement) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-indigo-600 text-white text-sm">Valider rectification</button>
                            </form>
                        @endif
                    </div>

                    @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFICATION_REQUESTED))
                        <form method="POST" action="{{ route('pap-elements.rectify', $papElement) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="justification" required placeholder="Justification obligatoire" class="flex-1 rounded border-slate-300 text-sm">
                            <input type="text" name="commentaire" placeholder="Commentaire (optionnel)" class="flex-1 rounded border-slate-300 text-sm">
                            <button type="submit" class="px-3 py-2 rounded bg-rose-600 text-white text-sm">Demander rectification</button>
                        </form>
                    @endif
                </div>

                <div class="panel p-4 flex flex-wrap items-center gap-2">
                    @can('pap_elements.update')
                        <a href="{{ route('pap-elements.edit', $papElement) }}" class="px-4 py-2 bg-slate-900 text-white rounded">Editer</a>
                    @endcan
                    @can('pap_elements.delete')
                        <form method="POST" action="{{ route('pap-elements.destroy', $papElement) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Supprimer</button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
