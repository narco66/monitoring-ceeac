<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">Monitoring CEEAC</div>
                        <div class="dashboard-title">Tableau de bord</div>
                        <div class="dashboard-subtitle">Suivi PAP GAR/RBM, execution financiere et alertes critiques.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Annee: {{ $anneePapId ? $anneesPap->firstWhere('id', $anneePapId)?->annee : 'Toutes' }}</span>
                        <span class="chip">Direction: {{ $structureId ? $structures->firstWhere('id', $structureId)?->nom : 'Toutes' }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

            <form method="GET" class="filter-panel p-4 grid grid-cols-1 sm:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm text-gray-600">Annee PAP</label>
                    <select name="annee_pap_id" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Toutes</option>
                        @foreach ($anneesPap as $annee)
                            <option value="{{ $annee->id }}" @selected($anneePapId == $annee->id)>
                                {{ $annee->annee }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Direction</label>
                    <select name="structure_id" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Toutes</option>
                        @foreach ($structures as $structure)
                            <option value="{{ $structure->id }}" @selected($structureId == $structure->id)>
                                {{ $structure->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Seuil vigilance (jours)</label>
                    <input type="number" name="seuil_vigilance" value="{{ $seuilVigilance }}" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Seuil critique (jours)</label>
                    <input type="number" name="seuil_critique" value="{{ $seuilCritique }}" class="mt-1 block w-full rounded border-gray-300">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Appliquer</button>
                </div>
            </form>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="kpi-card">
                    <div class="kpi-label">Elements PAP</div>
                    <div class="kpi-value">{{ $totalElements }}</div>
                    <div class="kpi-accent"></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Activites</div>
                    <div class="kpi-value">{{ $totalActivites }}</div>
                    <div class="kpi-accent" style="background: var(--ceeac-green);"></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-label">Taches</div>
                    <div class="kpi-value">{{ $totalTaches }}</div>
                    <div class="kpi-accent" style="background: var(--ceeac-blue);"></div>
                </div>
                <div class="kpi-card kpi-danger">
                    <div class="kpi-label">Risques critiques</div>
                    <div class="kpi-value">{{ $risquesCritiques }}</div>
                    <div class="kpi-accent" style="background: var(--ceeac-red);"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="panel p-6 lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <div class="text-sm font-semibold text-gray-700">Execution financiere</div>
                        <div class="text-xs text-gray-500">Decaissements / Budget total</div>
                    </div>
                    <div class="mt-4">
                        <div class="text-3xl font-semibold">
                            {{ $tauxExecution !== null ? $tauxExecution . ' %' : 'ND' }}
                        </div>
                        <div class="text-sm text-gray-600">
                            Budget total: {{ number_format($budgetsTotal, 2, '.', ' ') }} | Decaisse: {{ number_format($decaissements, 2, '.', ' ') }}
                        </div>
                    </div>
                </div>
                <div class="panel p-6">
                    <div class="text-sm font-semibold text-gray-700">Indicateurs renseignes</div>
                    <div class="mt-4 text-3xl font-semibold">{{ $indicateursAjour }}</div>
                    <div class="text-sm text-gray-500">Sur {{ $indicateursTotal }} indicateurs</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                <div class="panel p-6">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Budget par source</div>
                    <canvas id="chartBudgetSources" height="160"></canvas>
                    @if (!$chartBudgetSourcesHasData)
                        <div class="text-xs text-gray-500 mt-2">Aucune donnee.</div>
                    @endif
                </div>
                <div class="panel p-6">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Execution financiere</div>
                    <canvas id="chartExecution" height="160"></canvas>
                    @if (!$chartExecutionHasData)
                        <div class="text-xs text-gray-500 mt-2">Aucune donnee.</div>
                    @endif
                </div>
                <div class="panel p-6">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Risques par criticite</div>
                    <canvas id="chartRisques" height="160"></canvas>
                    @if (!$chartRisquesHasData)
                        <div class="text-xs text-gray-500 mt-2">Aucune donnee.</div>
                    @endif
                </div>
                <div class="panel p-6">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Couverture indicateurs</div>
                    <canvas id="chartIndicateurs" height="160"></canvas>
                    @if (!$chartIndicateursHasData)
                        <div class="text-xs text-gray-500 mt-2">Aucune donnee.</div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="panel p-6">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Budget par Axe</div>
                    <canvas id="chartBudgetParAxe" height="180"></canvas>
                    @if (!$chartBudgetParAxeHasData)
                        <div class="text-xs text-gray-500 mt-2">Aucune donnee.</div>
                    @endif
                </div>
                <div class="panel p-6">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Activites par Produit</div>
                    <canvas id="chartActivitesParProduit" height="180"></canvas>
                    @if (!$chartActivitesParProduitHasData)
                        <div class="text-xs text-gray-500 mt-2">Aucune donnee.</div>
                    @endif
                </div>
            </div>

            <div class="panel p-6">
                <div class="text-sm font-semibold text-gray-700 mb-4">Performance par Direction</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse ($directionWidgets as $direction)
                        <div class="mini-card">
                            <div class="text-sm font-semibold text-gray-700">{{ $direction['nom'] }}</div>
                            <div class="text-xs text-gray-500 mt-1">Activites: {{ $direction['activites'] }} | Taches: {{ $direction['taches'] }}</div>
                            <div class="mt-3 text-sm text-gray-600">
                                Budget: {{ number_format($direction['budget'], 2, '.', ' ') }}
                            </div>
                            <div class="text-sm text-gray-600">
                                Decaisse: {{ number_format($direction['decaissement'], 2, '.', ' ') }}
                            </div>
                            <div class="text-sm font-semibold {{ $direction['taux'] !== null && $direction['taux'] < 50 ? 'text-red-600' : 'text-gray-700' }}">
                                Taux: {{ $direction['taux'] !== null ? $direction['taux'] . ' %' : 'ND' }}
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">Aucune direction.</div>
                    @endforelse
                </div>
            </div>

            <div class="panel p-6">
                <div class="text-sm font-semibold text-gray-700 mb-4">Alertes - Retards critiques</div>
                <div class="flex items-center gap-4 mb-4">
                    <div class="text-xs text-gray-600">Vigilance: <span class="alert-badge" style="background: rgba(245, 158, 11, 0.15); color: var(--ceeac-yellow);">{{ $alertCounts['vigilance'] }}</span></div>
                    <div class="text-xs text-gray-600">Critique: <span class="alert-badge" style="background: rgba(239, 68, 68, 0.12); color: var(--ceeac-red);">{{ $alertCounts['critique'] }}</span></div>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Element</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fin prevue</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Retard (jours)</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Progression</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($retards as $retard)
                            <tr>
                                <td class="px-4 py-2">{{ $retard->papElement?->code }} - {{ $retard->papElement?->libelle }}</td>
                                <td class="px-4 py-2">{{ $retard->date_fin }}</td>
                                <td class="px-4 py-2 text-right">{{ $retard->days_late }}</td>
                                <td class="px-4 py-2">
                                    <span class="{{ $retard->niveau_alerte === 'CRITIQUE' ? 'text-red-600' : ($retard->niveau_alerte === 'VIGILANCE' ? 'text-yellow-600' : 'text-gray-600') }}">
                                        {{ $retard->niveau_alerte }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-right">{{ $retard->progression }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                    Aucun retard critique.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            if (!window.Chart) {
                console.warn("Chart.js indisponible.");
            }
            const budgetData = @json($chartBudgetSources);
            const executionData = @json($chartExecution);
            const risquesData = @json($chartRisques);
            const indicateursData = @json($chartIndicateurs);
            const budgetParAxeData = @json($chartBudgetParAxe);
            const activitesParProduitData = @json($chartActivitesParProduit);

            const ctxBudget = document.getElementById("chartBudgetSources");
            if (ctxBudget && window.Chart) new window.Chart(ctxBudget, {
                type: "doughnut",
                data: {
                    labels: budgetData.labels,
                    datasets: [{
                        data: budgetData.data,
                        backgroundColor: ["#1E4ED8", "#22C55E"],
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: "bottom" } },
                },
            });

            const ctxExecution = document.getElementById("chartExecution");
            if (ctxExecution && window.Chart) new window.Chart(ctxExecution, {
                type: "bar",
                data: {
                    labels: executionData.labels,
                    datasets: [{
                        label: "Montant",
                        data: executionData.data,
                        backgroundColor: "#1E4ED8",
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                },
            });

            const ctxRisques = document.getElementById("chartRisques");
            if (ctxRisques && window.Chart) new window.Chart(ctxRisques, {
                type: "bar",
                data: {
                    labels: risquesData.labels,
                    datasets: [{
                        label: "Risques",
                        data: risquesData.data,
                        backgroundColor: ["#22C55E", "#F59E0B", "#EF4444"],
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                },
            });

            const ctxIndicateurs = document.getElementById("chartIndicateurs");
            if (ctxIndicateurs && window.Chart) new window.Chart(ctxIndicateurs, {
                type: "doughnut",
                data: {
                    labels: indicateursData.labels,
                    datasets: [{
                        data: indicateursData.data,
                        backgroundColor: ["#22C55E", "#F59E0B"],
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: "bottom" } },
                },
            });

            const ctxBudgetParAxe = document.getElementById("chartBudgetParAxe");
            if (ctxBudgetParAxe && window.Chart) new window.Chart(ctxBudgetParAxe, {
                type: "bar",
                data: {
                    labels: budgetParAxeData.labels,
                    datasets: [{
                        label: "Budget",
                        data: budgetParAxeData.data,
                        backgroundColor: "#1E4ED8",
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                },
            });

            const ctxActivitesParProduit = document.getElementById("chartActivitesParProduit");
            if (ctxActivitesParProduit && window.Chart) new window.Chart(ctxActivitesParProduit, {
                type: "bar",
                data: {
                    labels: activitesParProduitData.labels,
                    datasets: [{
                        label: "Activites",
                        data: activitesParProduitData.data,
                        backgroundColor: "#22C55E",
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                },
            });
        </script>
    @endpush
</x-app-layout>
