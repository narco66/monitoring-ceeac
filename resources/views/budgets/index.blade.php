<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Budgets
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="dashboard-hero">
                <div>
                    <div class="dashboard-eyebrow">BUDGETS & FINANCES</div>
                    <div class="dashboard-title">Suivi budgetaire</div>
                    <div class="dashboard-subtitle">CEEAC, Partenaires, execution et justificatifs.</div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="chip">Total: {{ $totalBudgets ?? 0 }}</span>
                    <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
            <form method="GET" class="filter-panel p-4 grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-gray-600">Element PAP</label>
                    <select name="pap_element_id" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Tous</option>
                        @foreach ($elements as $element)
                            <option value="{{ $element->id }}" @selected(request('pap_element_id') == $element->id)>
                                {{ $element->code }} - {{ $element->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Justificatif</label>
                    <select name="justificatif" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Tous</option>
                        <option value="with" @selected(request('justificatif') === 'with')>Avec justificatif</option>
                        <option value="without" @selected(request('justificatif') === 'without')>Sans justificatif</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Filtrer</button>
                </div>
                <div class="flex items-end justify-end">
                    @can('budgets.create')
                        <a href="{{ route('budgets.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nouveau budget</a>
                    @endcan
                </div>
            </form>

            <div class="panel p-4 flex flex-wrap gap-3 text-sm">
                <span class="px-3 py-1 rounded-full bg-gray-50 text-gray-700">
                    Total budgets: {{ $totalBudgets ?? 0 }}
                </span>
                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700">
                    Avec justificatif: {{ $justificatifCounts['with'] ?? 0 }} ({{ $justificatifRatios['with'] ?? 0 }}%)
                </span>
                <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-700">
                    Sans justificatif: {{ $justificatifCounts['without'] ?? 0 }} ({{ $justificatifRatios['without'] ?? 0 }}%)
                </span>
            </div>

            <div class="panel">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Element</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">CEEAC</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Partenaires</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($budgets as $budget)
                            <tr>
                                <td class="px-4 py-2">{{ $budget->papElement?->code }} - {{ $budget->papElement?->libelle }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($budget->budget_ceeac, 2, '.', ' ') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($budget->budget_partenaires, 2, '.', ' ') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($budget->budget_total, 2, '.', ' ') }}</td>
                                <td class="px-4 py-2 text-right space-x-2">
                                    @can('budgets.view')
                                        <a href="{{ route('budgets.show', $budget) }}" class="text-blue-600">Voir</a>
                                    @endcan
                                    @can('budgets.update')
                                        <a href="{{ route('budgets.edit', $budget) }}" class="text-gray-700">Editer</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                    Aucun budget.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $budgets->links() }}
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
