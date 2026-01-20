<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            PAP - Chaine GAR/RBM
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="dashboard-hero">
                <div>
                    <div class="dashboard-eyebrow">PAP ANNUEL</div>
                    <div class="dashboard-title">Chaine GAR/RBM</div>
                    <div class="dashboard-subtitle">Structure officielle, codes, responsables et statut de validation.</div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="chip">Elements: {{ $elements->total() }}</span>
                    <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
            <form method="GET" class="filter-panel p-4 grid grid-cols-1 sm:grid-cols-4 gap-4">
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
                        @foreach ($niveaux as $niveau)
                            <option value="{{ $niveau }}" @selected(request('niveau') == $niveau)>{{ $niveau }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Structure</label>
                    <select name="responsable_structure_id" class="mt-1 block w-full rounded border-gray-300">
                        <option value="">Toutes</option>
                        @foreach ($structures as $structure)
                            <option value="{{ $structure->id }}" @selected(request('responsable_structure_id') == $structure->id)>
                                {{ $structure->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end justify-between gap-2">
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Filtrer</button>
                    @can('pap_elements.create')
                        <a href="{{ route('pap-elements.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nouvel element</a>
                    @endcan
                </div>
            </form>

            <div class="panel">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Libelle</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Annee</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Structure</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($elements as $element)
                            <tr>
                                <td class="px-4 py-2">{{ $element->code }}</td>
                                <td class="px-4 py-2">{{ $element->niveau }}</td>
                                <td class="px-4 py-2">{{ $element->libelle }}</td>
                                <td class="px-4 py-2">{{ $element->anneePap?->annee }}</td>
                                <td class="px-4 py-2">{{ $element->responsableStructure?->nom }}</td>
                                <td class="px-4 py-2 text-right space-x-2">
                                    @can('pap_elements.view')
                                        <a href="{{ route('pap-elements.show', $element) }}" class="text-blue-600">Voir</a>
                                    @endcan
                                    @can('pap_elements.update')
                                        <a href="{{ route('pap-elements.edit', $element) }}" class="text-gray-700">Editer</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">
                                    Aucun element PAP.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $elements->links() }}
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
