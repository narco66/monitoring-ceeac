<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Documents (GED)
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="dashboard-hero">
                <div>
                    <div class="dashboard-eyebrow">GED</div>
                    <div class="dashboard-title">Sources de verification</div>
                    <div class="dashboard-subtitle">Preuves documentaires rattachees aux activites et indicateurs.</div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="chip">Total: {{ $documents->total() }}</span>
                    <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="panel p-4 flex flex-wrap items-center justify-between gap-3">
                <div class="text-sm text-gray-600">
                    Sources de verification et preuves documentaires
                </div>
                @can('documents.create')
                    <a href="{{ route('documents.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Nouveau document</a>
                @endcan
            </div>

            <div class="panel">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Taille</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Charge par</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($documents as $document)
                            <tr>
                                <td class="px-4 py-2">{{ $document->nom }}</td>
                                <td class="px-4 py-2">{{ $document->type_document }}</td>
                                <td class="px-4 py-2">{{ number_format($document->taille / 1024, 2, '.', ' ') }} KB</td>
                                <td class="px-4 py-2">{{ $document->uploader?->name }}</td>
                                <td class="px-4 py-2 text-right space-x-2">
                                    @can('documents.view')
                                        <a href="{{ route('documents.show', $document) }}" class="text-blue-600">Voir</a>
                                    @endcan
                                    @can('documents.update')
                                        <a href="{{ route('documents.edit', $document) }}" class="text-gray-700">Editer</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">
                                    Aucun document.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $documents->links() }}
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
