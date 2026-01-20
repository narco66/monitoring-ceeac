<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Structures
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">Referentiel institutionnel</div>
                        <div class="dashboard-title">Structures et directions</div>
                        <div class="dashboard-subtitle">Referentiel des directions, departements et structures rattachees.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">CEEAC</span>
                        <span class="chip">RBAC</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="text-sm text-gray-600">
                        Referentiel des directions et structures rattachees
                    </div>
                    @can('structures.create')
                        <a href="{{ route('structures.create') }}" class="inline-flex items-center px-4 py-2 bg-[#1E4ED8] text-white rounded">
                            Nouvelle structure
                        </a>
                    @endcan
                </div>

                <div class="panel overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Parent</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($structures as $structure)
                                <tr>
                                    <td class="px-4 py-2">{{ $structure->nom }}</td>
                                    <td class="px-4 py-2">{{ $structure->type }}</td>
                                    <td class="px-4 py-2">{{ $structure->code }}</td>
                                    <td class="px-4 py-2">{{ $structure->parent?->nom }}</td>
                                    <td class="px-4 py-2 text-right space-x-2">
                                        @can('structures.view')
                                            <a href="{{ route('structures.show', $structure) }}" class="text-blue-600">Voir</a>
                                        @endcan
                                        @can('structures.update')
                                            <a href="{{ route('structures.edit', $structure) }}" class="text-gray-700">Editer</a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                        Aucune structure enregistree.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div>
                    {{ $structures->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
