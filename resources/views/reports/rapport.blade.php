<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Rapport institutionnel
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow rounded p-6">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        Periode: {{ $periodeType }} {{ $periodeRef }}
                    </div>
                    <a href="{{ route('reports.rapport.pdf', ['annee_pap_id' => $anneePapId, 'periode_type' => $periodeType, 'periode_ref' => $periodeRef]) }}" class="px-4 py-2 bg-gray-800 text-white rounded">
                        Export PDF
                    </a>
                </div>
                <div class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="border rounded p-4">
                        <div class="text-xs text-gray-500 uppercase">Budget total</div>
                        <div class="text-lg font-semibold">{{ number_format($budgetsTotal, 2, '.', ' ') }}</div>
                    </div>
                    <div class="border rounded p-4">
                        <div class="text-xs text-gray-500 uppercase">Decaissements</div>
                        <div class="text-lg font-semibold">{{ number_format($decaissements, 2, '.', ' ') }}</div>
                    </div>
                    <div class="border rounded p-4">
                        <div class="text-xs text-gray-500 uppercase">Taux execution</div>
                        <div class="text-lg font-semibold">{{ $tauxExecution !== null ? $tauxExecution . ' %' : 'ND' }}</div>
                    </div>
                </div>
                <div class="mt-4 text-sm text-gray-600">
                    Risques critiques: <span class="font-semibold text-red-600">{{ $risquesCritiques }}</span>
                </div>
            </div>

            <div class="bg-white shadow rounded p-6">
                <div class="text-sm font-semibold text-gray-700 mb-4">Indicateurs</div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Element</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Indicateur</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Baseline</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cible</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Derniere realisation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($indicateurs as $indicateur)
                            @php
                                $baseline = $indicateur->valeurs->firstWhere('type_valeur', 'BASELINE_N_1');
                                $cible = $indicateur->valeurs->firstWhere('type_valeur', 'CIBLE_N');
                                $realisation = $indicateur->valeurs->where('type_valeur', 'REALISATION')->sortByDesc('periode_ref')->first();
                            @endphp
                            <tr>
                                <td class="px-4 py-2">{{ $indicateur->papElement?->code }}</td>
                                <td class="px-4 py-2">{{ $indicateur->libelle }}</td>
                                <td class="px-4 py-2">{{ $baseline?->valeur }}</td>
                                <td class="px-4 py-2">{{ $cible?->valeur }}</td>
                                <td class="px-4 py-2">{{ $realisation?->valeur }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                    Aucun indicateur.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $indicateurs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
