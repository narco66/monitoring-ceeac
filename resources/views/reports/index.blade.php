<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporting
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow rounded p-6">
                <div class="text-sm font-semibold text-gray-700 mb-4">Generer un rapport</div>
                <form method="GET" action="{{ route('reports.rapport') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600">Annee PAP</label>
                        <select name="annee_pap_id" class="mt-1 block w-full rounded border-gray-300">
                            <option value="">Toutes</option>
                            @foreach ($annees as $annee)
                                <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600">Type de periode</label>
                        <select name="periode_type" class="mt-1 block w-full rounded border-gray-300">
                            <option value="MENSUEL">MENSUEL</option>
                            <option value="TRIMESTRE">TRIMESTRE</option>
                            <option value="SEMESTRE">SEMESTRE</option>
                            <option value="ANNUEL">ANNUEL</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600">Reference periode</label>
                        <input type="text" name="periode_ref" placeholder="2026-01 / 2026-T1" class="mt-1 block w-full rounded border-gray-300">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Generer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
