<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Annees PAP
            </h2>
            <p class="text-sm text-slate-500">Suivi et parametrage des cycles annuels.</p>
        </div>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">PILOTAGE PAP</div>
                        <div class="dashboard-title">Annees PAP</div>
                        <div class="dashboard-subtitle">Suivi et parametrage des cycles annuels.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Total: {{ $annees->total() }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="text-sm text-slate-600">
                        Gestion des annees PAP
                    </div>
                    @can('annee_pap.create')
                        <a href="{{ route('annee-paps.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 4a1 1 0 011 1v4h4a1 1 0 110 2h-4v4a1 1 0 11-2 0v-4H5a1 1 0 110-2h4V5a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Nouvelle annee
                        </a>
                    @endcan
                </div>

                <div class="panel overflow-hidden">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Annee</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Debut</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Fin</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Statut</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($annees as $annee)
                                @php
                                    $statut = strtolower((string) $annee->statut);
                                    $statutClass = match (true) {
                                        str_contains($statut, 'actif') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        str_contains($statut, 'clot') => 'bg-slate-100 text-slate-600 border-slate-200',
                                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $annee->annee }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ optional($annee->date_debut)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ optional($annee->date_fin)->format('Y-m-d') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold {{ $statutClass }}">
                                            {{ $annee->statut }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-3">
                                        @can('annee_pap.view')
                                                <a href="{{ route('annee-paps.show', $annee) }}" class="text-blue-600 hover:text-blue-700 font-semibold">Voir</a>
                                        @endcan
                                        @can('annee_pap.update')
                                                <a href="{{ route('annee-paps.edit', $annee) }}" class="text-slate-600 hover:text-slate-900 font-semibold">Editer</a>
                                        @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                        Aucune annee enregistree.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pt-2">
                    {{ $annees->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
