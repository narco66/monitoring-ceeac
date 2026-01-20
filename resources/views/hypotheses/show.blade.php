<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Hypothese
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">HYPOTHESES</div>
                        <div class="dashboard-title">Detail hypothese</div>
                        <div class="dashboard-subtitle">Informations, categorie et responsables.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Categorie: {{ $hypothese->categorie ?? 'N/A' }}</span>
                        <span class="chip">Statut: {{ \App\Support\WorkflowState::label($hypothese->statut) }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6 space-y-4">
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Element</div>
                        <div class="text-lg font-semibold text-slate-900">{{ $hypothese->papElement?->code }} - {{ $hypothese->papElement?->libelle }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 uppercase tracking-wider">Libelle</div>
                        <div class="text-slate-700">{{ $hypothese->libelle }}</div>
                    </div>
                    @if ($hypothese->description)
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Description</div>
                            <div class="text-sm text-slate-700">{{ $hypothese->description }}</div>
                        </div>
                    @endif
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Categorie</div>
                            <div class="font-medium text-slate-800">{{ $hypothese->categorie ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Statut</div>
                            <div class="font-medium text-slate-800">{{ \App\Support\WorkflowState::label($hypothese->statut) }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Responsable</div>
                            <div class="font-medium text-slate-800">{{ $hypothese->responsableStructure?->nom }}</div>
                        </div>
                    </div>
                    @if ($hypothese->responsableUser)
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Responsable operationnel</div>
                            <div class="font-medium text-slate-800">{{ $hypothese->responsableUser->name }}</div>
                        </div>
                    @endif
                </div>

                <div class="panel p-4 flex flex-wrap items-center gap-2">
                    @can('hypotheses.update')
                        <a href="{{ route('hypotheses.edit', $hypothese) }}" class="px-4 py-2 bg-slate-900 text-white rounded">Editer</a>
                    @endcan
                    @can('hypotheses.delete')
                        <form method="POST" action="{{ route('hypotheses.destroy', $hypothese) }}">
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
