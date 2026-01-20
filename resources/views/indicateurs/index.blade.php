<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Indicateurs
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="dashboard-hero">
                <div>
                    <div class="dashboard-eyebrow">INDICATEURS</div>
                    <div class="dashboard-title">IOV & performance</div>
                    <div class="dashboard-subtitle">Baselines, cibles et realisations periodiques.</div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="chip">Total: {{ $indicateurs->total() }}</span>
                    <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
            <form method="GET" class="filter-panel p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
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
                <div class="flex items-end">
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Filtrer</button>
                </div>
                <div class="flex items-end justify-end">
                    @can('indicateurs.create')
                        <a href="{{ route('indicateurs.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nouvel indicateur</a>
                    @endcan
                </div>
            </form>

            <div class="panel">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Libelle</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unite</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Periodicite</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Element</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($indicateurs as $indicateur)
                            <tr>
                                <td class="px-4 py-2">{{ $indicateur->code }}</td>
                                <td class="px-4 py-2">{{ $indicateur->libelle }}</td>
                                <td class="px-4 py-2">{{ $indicateur->unite }}</td>
                                <td class="px-4 py-2">{{ $indicateur->periodicite }}</td>
                                <td class="px-4 py-2">{{ $indicateur->papElement?->code }}</td>
                                <td class="px-4 py-2 text-right space-x-2">
                                    @can('indicateurs.view')
                                        <a href="{{ route('indicateurs.show', $indicateur) }}" class="text-blue-600">Voir</a>
                                    @endcan
                                    @can('indicateurs.update')
                                        <a href="{{ route('indicateurs.edit', $indicateur) }}" class="text-gray-700">Editer</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">
                                    Aucun indicateur.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $indicateurs->links() }}
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
