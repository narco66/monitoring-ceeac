<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Structure
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">Referentiel institutionnel</div>
                        <div class="dashboard-title">Fiche structure</div>
                        <div class="dashboard-subtitle">Informations detaillees et rattachements.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">CEEAC</span>
                        <span class="chip">Structure</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500 uppercase">Nom</div>
                            <div class="text-lg font-semibold">{{ $structure->nom }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase">Type</div>
                            <div>{{ $structure->type }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase">Code</div>
                            <div>{{ $structure->code }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 uppercase">Parent</div>
                            <div>{{ $structure->parent?->nom }}</div>
                        </div>
                    </div>
                </div>

                @if ($structure->children->isNotEmpty())
                    <div class="panel p-6">
                        <div class="text-sm font-semibold text-gray-700 mb-2">Sous-structures</div>
                        <ul class="list-disc pl-6 text-sm text-gray-600">
                            @foreach ($structure->children as $child)
                                <li>{{ $child->nom }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex items-center gap-2">
                    @can('structures.update')
                        <a href="{{ route('structures.edit', $structure) }}" class="px-4 py-2 bg-gray-100 rounded">Editer</a>
                    @endcan
                    @can('structures.delete')
                        <form method="POST" action="{{ route('structures.destroy', $structure) }}">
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
