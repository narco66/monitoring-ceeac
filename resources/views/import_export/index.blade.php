<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Import / Export PAP
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">Interoperabilite PAP</div>
                        <div class="dashboard-title">Import / Export PAP officiel</div>
                        <div class="dashboard-subtitle">Chargement controle, extraction conforme et traçabilite institutionnelle.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Format Excel CEEAC</span>
                        <span class="chip">Export PDF</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                @if (session('import_summary'))
                    <div class="panel p-5 space-y-2">
                        <div class="text-sm font-semibold text-gray-700">Resume import</div>
                        <div class="text-sm text-gray-600">
                            Elements: {{ session('import_summary.elements') }} |
                            Indicateurs: {{ session('import_summary.indicateurs') }} |
                            Valeurs indicateurs: {{ session('import_summary.indicateur_valeurs') }} |
                            Budgets: {{ session('import_summary.budgets') }} |
                            Executions: {{ session('import_summary.executions') }} |
                            Risques: {{ session('import_summary.risques') }} |
                            Mitigations: {{ session('import_summary.mitigations') }} |
                            Plannings: {{ session('import_summary.plannings') }} |
                            Dependances: {{ session('import_summary.dependances') }} |
                            GED ignore: {{ session('import_summary.ged_ignored') }}
                        </div>
                        @if (!empty(session('import_summary.errors')))
                            <div class="mt-2 text-sm text-red-600 space-y-1">
                                @foreach (session('import_summary.errors') as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="panel p-6 space-y-3">
                        <div class="text-sm font-semibold text-gray-700">Template PAP</div>
                        <div class="text-sm text-gray-600">Telechargez le modele Excel officiel pour l import.</div>
                        <a href="{{ route('import-export.template') }}" class="inline-flex items-center px-4 py-2 bg-[#1E4ED8] text-white rounded">Telecharger template</a>
                    </div>
                    <div class="panel p-6 space-y-4 lg:col-span-2">
                        <div class="text-sm font-semibold text-gray-700">Import PAP</div>
                        <form method="POST" action="{{ route('import-export.import') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @csrf
                            <div>
                                <label class="block text-sm text-gray-600">Annee PAP</label>
                                <select name="annee_pap_id" class="mt-1 block w-full rounded border-gray-300">
                                    @foreach ($annees as $annee)
                                        <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                                    @endforeach
                                </select>
                                @error('annee_pap_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600">Fichier</label>
                                <input type="file" name="fichier" class="mt-1 block w-full rounded border-gray-300">
                                @error('fichier') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded">Importer</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="panel p-6 space-y-4">
                    <div class="text-sm font-semibold text-gray-700">Export PAP</div>
                    <form method="GET" action="{{ route('import-export.export') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600">Annee PAP</label>
                            <select name="annee_pap_id" class="mt-1 block w-full rounded border-gray-300">
                                <option value="">Toutes</option>
                                @foreach ($annees as $annee)
                                    <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Exporter Excel</button>
                        </div>
                    </form>
                    <form method="GET" action="{{ route('import-export.export-pdf') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm text-gray-600">Annee PAP</label>
                            <select name="annee_pap_id" class="mt-1 block w-full rounded border-gray-300">
                                <option value="">Toutes</option>
                                @foreach ($annees as $annee)
                                    <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded">Exporter PDF</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
