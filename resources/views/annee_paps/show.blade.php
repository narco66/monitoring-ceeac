<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Annee PAP {{ $anneePap->annee }}
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">PILOTAGE PAP</div>
                        <div class="dashboard-title">Annee {{ $anneePap->annee }}</div>
                        <div class="dashboard-subtitle">Detail du cycle annuel et statut.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Statut: {{ $anneePap->statut }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm text-slate-700">
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Annee</div>
                            <div class="text-2xl font-semibold text-slate-900">{{ $anneePap->annee }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Statut</div>
                            <div class="text-lg font-semibold text-slate-900">{{ $anneePap->statut }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Date debut</div>
                            <div class="font-medium text-slate-800">{{ optional($anneePap->date_debut)->format('Y-m-d') }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 uppercase tracking-wider">Date fin</div>
                            <div class="font-medium text-slate-800">{{ optional($anneePap->date_fin)->format('Y-m-d') }}</div>
                        </div>
                    </div>
                </div>

                <div class="panel p-4 flex flex-wrap items-center gap-2">
                    @can('annee_pap.update')
                        <a href="{{ route('annee-paps.edit', $anneePap) }}" class="px-4 py-2 bg-slate-900 text-white rounded">Editer</a>
                    @endcan
                    @can('annee_pap.validate')
                        <form method="POST" action="{{ route('annee-paps.cloturer', $anneePap) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded">Cloturer</button>
                        </form>
                        <form method="POST" action="{{ route('annee-paps.archiver', $anneePap) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-slate-700 text-white rounded">Archiver</button>
                        </form>
                    @endcan
                    @can('annee_pap.delete')
                        <form method="POST" action="{{ route('annee-paps.destroy', $anneePap) }}">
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
