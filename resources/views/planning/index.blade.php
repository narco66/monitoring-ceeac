<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Planification & Gantt
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">PLANIFICATION PAP</div>
                        <div class="dashboard-title">Planification & Gantt</div>
                        <div class="dashboard-subtitle">Suivi temporel des activites et taches par periode.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Plannings: {{ $plannings->total() }}</span>
                        <span class="chip">Vue: {{ $viewMode ?? 'Month' }}</span>
                        @if (request('annee_pap_id'))
                            <span class="chip">Annee: {{ request('annee_pap_id') }}</span>
                        @endif
                    </div>
                </div>

                <form method="GET" class="panel p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600">Annee PAP</label>
                        <select name="annee_pap_id" class="mt-1 block w-full rounded border-gray-300">
                            <option value="">Toutes</option>
                            @foreach ($annees as $annee)
                                <option value="{{ $annee->id }}" @selected(request('annee_pap_id') == $annee->id)>
                                    {{ $annee->annee }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600">Niveau</label>
                        <select name="niveau" class="mt-1 block w-full rounded border-gray-300">
                            <option value="">Tous</option>
                            @foreach (['A', 'TACHE'] as $niveau)
                                <option value="{{ $niveau }}" @selected(request('niveau') == $niveau)>{{ $niveau }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end justify-between gap-2">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Filtrer</button>
                        @can('planning.create')
                            <a href="{{ route('planning.create') }}" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Nouveau planning</a>
                        @endcan
                    </div>
                </form>

                <div class="panel p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="text-sm font-semibold text-gray-700">Vue Gantt (simplifiee)</div>
                        <div class="text-xs text-gray-500">Jour / Semaine / Mois / Trimestre / Annee</div>
                    </div>
                    @if ($plannings->count() > 0)
                        <div id="gantt" class="mt-4" style="min-height: 320px;"></div>
                    @else
                        <div class="mt-4 text-sm text-gray-500">Aucun planning pour afficher le Gantt.</div>
                    @endif
                </div>

                <div class="panel overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Element</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Debut</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fin</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Periode</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Progression</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plannings as $planning)
                                <tr>
                                    <td class="px-4 py-2">{{ $planning->papElement?->code }} - {{ $planning->papElement?->libelle }}</td>
                                    <td class="px-4 py-2">{{ $planning->date_debut }}</td>
                                    <td class="px-4 py-2">{{ $planning->date_fin }}</td>
                                    <td class="px-4 py-2">
                                        {{ $planning->periode_type ?? 'N/A' }}
                                        @if ($planning->periode_ref)
                                            <div class="text-xs text-gray-500">{{ $planning->periode_ref }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2">{{ $planning->statut_execution ?? 'NON_DEMARREE' }}</td>
                                    <td class="px-4 py-2 text-right">{{ $planning->progression }}%</td>
                                    <td class="px-4 py-2 text-right space-x-2">
                                        @can('planning.view')
                                            <a href="{{ route('planning.show', $planning) }}" class="text-blue-600">Voir</a>
                                        @endcan
                                        @can('planning.update')
                                            <a href="{{ route('planning.edit', $planning) }}" class="text-gray-700">Editer</a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">
                                        Aucun planning enregistre.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div>
                    {{ $plannings->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        @php
            $ganttTasks = $plannings->map(function ($planning) {
                return [
                    'id' => (string) $planning->id,
                    'name' => trim(($planning->papElement?->code ?? '') . ' - ' . ($planning->papElement?->libelle ?? '')),
                    'start' => optional($planning->date_debut)->format('Y-m-d'),
                    'end' => optional($planning->date_fin)->format('Y-m-d'),
                    'progress' => (int) $planning->progression,
                ];
            })->values();
        @endphp
        <script>
            window.__GANTT_TASKS__ = @json($ganttTasks);
            window.__GANTT_VIEW_MODE__ = @json($viewMode ?? 'Month');

        </script>
        @vite('resources/js/planning-gantt.js')
    @endpush
</x-app-layout>
