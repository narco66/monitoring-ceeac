<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Acces refuse
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-10">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="panel p-6">
                    <div class="flex items-start gap-4">
                        <span class="mt-0.5 inline-flex h-10 w-10 items-center justify-center rounded-full bg-rose-100 text-rose-700">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9a1 1 0 012 0v4a1 1 0 01-2 0V9zm1-4a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <div>
                            <div class="text-lg font-semibold text-slate-900">Action non autorisee</div>
                            <div class="text-sm text-slate-600 mt-1">
                                Vous n'avez pas les droits necessaires pour acceder a cette page.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ url()->previous() }}" class="px-4 py-2 rounded bg-slate-100 text-slate-700">
                        Retour
                    </a>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded bg-[#1E4ED8] text-white">
                        Aller au tableau de bord
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
