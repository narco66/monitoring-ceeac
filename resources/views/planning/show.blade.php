<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Planning
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white shadow rounded p-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Element</div>
                        <div class="text-lg font-semibold">{{ $planning->papElement?->code }} - {{ $planning->papElement?->libelle }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Debut</div>
                        <div>{{ $planning->date_debut }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Fin</div>
                        <div>{{ $planning->date_fin }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Duree</div>
                        <div>{{ $planning->duree }} jours</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Periode</div>
                        <div>{{ $planning->periode_type ?? 'N/A' }} {{ $planning->periode_ref ? '(' . $planning->periode_ref . ')' : '' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Progression</div>
                        <div>{{ $planning->progression }}%</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Statut execution</div>
                        <div>{{ $planning->statut_execution ?? 'NON_DEMARREE' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 uppercase">Jalon</div>
                        <div>{{ $planning->jalon ? 'Oui' : 'Non' }}</div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @can('planning.update')
                    <a href="{{ route('planning.edit', $planning) }}" class="px-4 py-2 bg-gray-100 rounded">Editer</a>
                @endcan
                @can('planning.delete')
                    <form method="POST" action="{{ route('planning.destroy', $planning) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Supprimer</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
