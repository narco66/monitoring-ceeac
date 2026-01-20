<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Document
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">GED</div>
                        <div class="dashboard-title">Document {{ $document->nom }}</div>
                        <div class="dashboard-subtitle">Caracteristiques et liaisons associees.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Type: {{ $document->type_document }}</span>
                        <span class="chip">Statut: {{ \App\Support\WorkflowState::label($document->statut) }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Nom</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $document->nom }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Type</div>
                            <div class="font-medium text-slate-800">{{ $document->type_document }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Taille</div>
                            <div class="font-medium text-slate-800">{{ number_format($document->taille / 1024, 2, '.', ' ') }} KB</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Mime</div>
                            <div class="font-medium text-slate-800">{{ $document->mime_type }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Hash</div>
                            <div class="text-xs break-all text-slate-700">{{ $document->hash }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Statut</div>
                            <div class="font-medium text-slate-800">{{ \App\Support\WorkflowState::label($document->statut) }}</div>
                        </div>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="text-sm font-semibold text-slate-700 mb-2">Liaisons</div>
                    @forelse ($document->liens as $lien)
                        <div class="text-sm text-slate-600">
                            PAP: {{ $lien->papElement?->code }} | Indicateur: {{ $lien->indicateur?->libelle }} | Periode: {{ $lien->periode_ref }}
                        </div>
                        <div class="text-sm text-slate-500 mb-2">{{ $lien->description }}</div>
                    @empty
                        <div class="text-sm text-slate-500">Aucune liaison enregistree.</div>
                    @endforelse
                </div>

                @php
                    $etatWorkflow = \App\Support\WorkflowState::normalize($document->statut);
                @endphp
                <div class="panel p-6 space-y-3">
                    <div class="text-sm font-semibold text-slate-700">Workflow</div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::SUBMITTED))
                            <form method="POST" action="{{ route('documents.submit', $document) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-blue-600 text-white text-sm">Soumettre</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::IN_REVIEW))
                            <form method="POST" action="{{ route('documents.review', $document) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-amber-500 text-white text-sm">Mettre en revue</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::VALIDATED))
                            <form method="POST" action="{{ route('documents.validate', $document) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-emerald-600 text-white text-sm">Valider</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::LOCKED))
                            <form method="POST" action="{{ route('documents.lock', $document) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-slate-800 text-white text-sm">Verrouiller</button>
                            </form>
                        @endif
                        @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFIED))
                            <form method="POST" action="{{ route('documents.rectify.validate', $document) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded bg-indigo-600 text-white text-sm">Valider rectification</button>
                            </form>
                        @endif
                    </div>

                    @if (\App\Support\WorkflowState::canTransition($etatWorkflow, \App\Support\WorkflowState::RECTIFICATION_REQUESTED))
                        <form method="POST" action="{{ route('documents.rectify', $document) }}" class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="justification" required placeholder="Justification obligatoire" class="flex-1 rounded border-slate-300 text-sm">
                            <input type="text" name="commentaire" placeholder="Commentaire (optionnel)" class="flex-1 rounded border-slate-300 text-sm">
                            <button type="submit" class="px-3 py-2 rounded bg-rose-600 text-white text-sm">Demander rectification</button>
                        </form>
                    @endif
                </div>

                <div class="panel p-4 flex flex-wrap items-center gap-2">
                    @can('documents.update')
                        <a href="{{ route('documents.edit', $document) }}" class="px-4 py-2 bg-slate-900 text-white rounded">Editer</a>
                    @endcan
                    @can('documents.delete')
                        <form method="POST" action="{{ route('documents.destroy', $document) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Supprimer</button>
                        </form>
                    @endcan
                    <a href="{{ route('documents.download', $document) }}" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Telecharger</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
