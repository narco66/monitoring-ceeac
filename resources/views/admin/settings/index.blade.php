<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Administration - Parametres
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">ADMINISTRATION</div>
                        <div class="dashboard-title">Parametres</div>
                        <div class="dashboard-subtitle">Configuration de base et metadonnees systeme.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Environnement: {{ strtoupper($appEnv) }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Nom application</div>
                            <div class="text-sm font-semibold text-slate-800">{{ $appName }}</div>
                        </div>
                        <div>
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">URL</div>
                            <div class="text-sm font-semibold text-slate-800">{{ $appUrl }}</div>
                        </div>
                        <div>
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Timezone</div>
                            <div class="text-sm font-semibold text-slate-800">{{ $timezone }}</div>
                        </div>
                        <div>
                            <div class="text-xs uppercase tracking-[0.2em] text-slate-400">Locale</div>
                            <div class="text-sm font-semibold text-slate-800">{{ $locale }}</div>
                        </div>
                    </div>

                    <div class="text-xs text-slate-500">
                        Cette page est en lecture seule. Les parametres avancés pourront etre administres via un module
                        de configuration institutionnelle si necessaire.
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
