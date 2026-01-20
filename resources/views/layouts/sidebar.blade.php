@php
    $linkBase = 'flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition';
    $linkInactive = 'text-white/80 hover:text-white hover:bg-white/10';
    $linkActive = 'bg-white text-[#1E4ED8] font-semibold shadow-sm';

    $unreadNotifications = Auth::user()?->unreadNotifications()->count() ?? 0;

    $openSection = 'dashboard';
    if (request()->routeIs('annee-paps.*', 'pap-elements.*')) {
        $openSection = 'pap';
    } elseif (request()->routeIs('indicateurs.*', 'risques.*', 'hypotheses.*')) {
        $openSection = 'suivi';
    } elseif (request()->routeIs('notifications.*')) {
        $openSection = 'suivi';
    } elseif (request()->routeIs('planning.*')) {
        $openSection = 'planification';
    } elseif (request()->routeIs('budgets.*')) {
        $openSection = 'finances';
    } elseif (request()->routeIs('documents.*')) {
        $openSection = 'documents';
    } elseif (request()->routeIs('import-export.*', 'reports.*', 'audit.*')) {
        $openSection = 'reporting';
    } elseif (request()->routeIs('structures.*', 'admin.*')) {
        $openSection = 'admin';
    }
@endphp

<div class="px-4 py-6 border-b border-white/10">
    <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-xl bg-white/15 flex items-center justify-center text-white font-semibold">
            CEEAC
        </div>
        <div>
            <div class="text-sm font-semibold tracking-wide">MONITORING-CEEAC</div>
            <div class="text-xs text-white/70">Suivi du PAP</div>
        </div>
    </div>
</div>

<nav class="px-2 py-4 space-y-4" x-data="{ open: '{{ $openSection }}' }">
    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'dashboard' ? null : 'dashboard'">
            Tableau de bord
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'dashboard' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'dashboard'" x-collapse>
            <a href="{{ route('dashboard') }}" class="{{ $linkBase }} {{ request()->routeIs('dashboard') ? $linkActive : $linkInactive }}">
                Vue executive
            </a>
            <a href="{{ route('dashboard', ['vue' => 'presidence']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('dashboard', ['vue' => 'presidence'])) ? $linkActive : $linkInactive }}">
                Vue presidence
            </a>
            <a href="{{ route('dashboard', ['vue' => 'commissaires']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('dashboard', ['vue' => 'commissaires'])) ? $linkActive : $linkInactive }}">
                Vue commissaires
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'pap' ? null : 'pap'">
            PAP
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'pap' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'pap'" x-collapse>
            @can('annee_pap.view')
                <a href="{{ route('annee-paps.index') }}" class="{{ $linkBase }} {{ request()->routeIs('annee-paps.*') ? $linkActive : $linkInactive }}">
                Annees PAP
                </a>
            @endcan
            @can('pap_elements.view')
                <a href="{{ route('pap-elements.index') }}" class="{{ $linkBase }} {{ request()->routeIs('pap-elements.*') ? $linkActive : $linkInactive }}">
                    Chaine GAR/RBM
                </a>
            @endcan
            <a href="{{ route('pap-elements.index', ['niveau' => 'AXE']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('pap-elements.index', ['niveau' => 'AXE'])) ? $linkActive : $linkInactive }}">
                Axes strategiques
            </a>
            <a href="{{ route('pap-elements.index', ['niveau' => 'P']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('pap-elements.index', ['niveau' => 'P'])) ? $linkActive : $linkInactive }}">
                Produits
            </a>
            <a href="{{ route('pap-elements.index', ['niveau' => 'SP']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('pap-elements.index', ['niveau' => 'SP'])) ? $linkActive : $linkInactive }}">
                Sous-produits
            </a>
            <a href="{{ route('pap-elements.index', ['niveau' => 'A']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('pap-elements.index', ['niveau' => 'A'])) ? $linkActive : $linkInactive }}">
                Activites
            </a>
            <a href="{{ route('pap-elements.index', ['niveau' => 'TACHE']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('pap-elements.index', ['niveau' => 'TACHE'])) ? $linkActive : $linkInactive }}">
                Taches
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'suivi' ? null : 'suivi'">
            Suivi
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'suivi' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'suivi'" x-collapse>
            @can('indicateurs.view')
                <a href="{{ route('indicateurs.index') }}" class="{{ $linkBase }} {{ request()->routeIs('indicateurs.*') ? $linkActive : $linkInactive }}">
                    Indicateurs
                </a>
            @endcan
            @can('risques.view')
                <a href="{{ route('risques.index') }}" class="{{ $linkBase }} {{ request()->routeIs('risques.*') ? $linkActive : $linkInactive }}">
                    Risques
                </a>
            @endcan
            @can('hypotheses.view')
                <a href="{{ route('hypotheses.index') }}" class="{{ $linkBase }} {{ request()->routeIs('hypotheses.*') ? $linkActive : $linkInactive }}">
                    Hypotheses
                </a>
            @endcan
            <a href="{{ route('notifications.index') }}" class="{{ $linkBase }} {{ request()->routeIs('notifications.*') ? $linkActive : $linkInactive }}">
                Notifications
                @if ($unreadNotifications > 0)
                    <span class="ml-auto inline-flex items-center rounded-full bg-rose-500 text-white px-2 py-0.5 text-xs font-semibold">
                        {{ $unreadNotifications }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'planification' ? null : 'planification'">
            Planification
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'planification' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'planification'" x-collapse>
            <a href="{{ route('planning.index') }}" class="{{ $linkBase }} {{ request()->routeIs('planning.*') ? $linkActive : $linkInactive }}">
                Avancement physique
            </a>
            @can('planning.view')
                <a href="{{ route('planning.index') }}" class="{{ $linkBase }} {{ request()->routeIs('planning.*') ? $linkActive : $linkInactive }}">
                    Planning Gantt
                </a>
            @endcan
            @can('planning.view')
                <a href="{{ route('planning.index', ['vue' => 'annuel']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['vue' => 'annuel'])) ? $linkActive : $linkInactive }}">
                    Gantt annuel
                </a>
                <a href="{{ route('planning.index', ['filtre' => 'direction']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['filtre' => 'direction'])) ? $linkActive : $linkInactive }}">
                    Gantt par Direction
                </a>
                <a href="{{ route('planning.index', ['filtre' => 'axe-produit']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['filtre' => 'axe-produit'])) ? $linkActive : $linkInactive }}">
                    Gantt par Axe/Produit
                </a>
                <a href="{{ route('planning.index', ['filtre' => 'financement']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['filtre' => 'financement'])) ? $linkActive : $linkInactive }}">
                    Gantt par Financement
                </a>
                <a href="{{ route('planning.index', ['filtre' => 'statut']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['filtre' => 'statut'])) ? $linkActive : $linkInactive }}">
                    Gantt par Statut
                </a>
                <a href="{{ route('planning.index', ['echelle' => 'jour']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['echelle' => 'jour'])) ? $linkActive : $linkInactive }}">
                    Vue Jour
                </a>
                <a href="{{ route('planning.index', ['echelle' => 'semaine']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['echelle' => 'semaine'])) ? $linkActive : $linkInactive }}">
                    Vue Semaine
                </a>
                <a href="{{ route('planning.index', ['echelle' => 'mois']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['echelle' => 'mois'])) ? $linkActive : $linkInactive }}">
                    Vue Mois
                </a>
                <a href="{{ route('planning.index', ['echelle' => 'trimestre']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['echelle' => 'trimestre'])) ? $linkActive : $linkInactive }}">
                    Vue Trimestre
                </a>
                <a href="{{ route('planning.index', ['echelle' => 'annee']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('planning.index', ['echelle' => 'annee'])) ? $linkActive : $linkInactive }}">
                    Vue Annee
                </a>
            @endcan
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'finances' ? null : 'finances'">
            Finances
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'finances' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'finances'" x-collapse>
            @can('budgets.view')
                <a href="{{ route('budgets.index') }}" class="{{ $linkBase }} {{ request()->routeIs('budgets.*') ? $linkActive : $linkInactive }}">
                    Budgets
                </a>
            @endcan
            <a href="{{ route('budgets.index', ['source' => 'ceeac']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('budgets.index', ['source' => 'ceeac'])) ? $linkActive : $linkInactive }}">
                Budgets CEEAC
            </a>
            <a href="{{ route('budgets.index', ['source' => 'partenaires']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('budgets.index', ['source' => 'partenaires'])) ? $linkActive : $linkInactive }}">
                Budgets partenaires
            </a>
            <a href="{{ route('budgets.index', ['vue' => 'execution']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('budgets.index', ['vue' => 'execution'])) ? $linkActive : $linkInactive }}">
                Execution financiere
            </a>
            <a href="{{ route('budgets.index', ['vue' => 'ecarts']) }}" class="{{ $linkBase }} {{ request()->fullUrlIs(route('budgets.index', ['vue' => 'ecarts'])) ? $linkActive : $linkInactive }}">
                Ecarts budgetaires
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'documents' ? null : 'documents'">
            Documents
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'documents' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'documents'" x-collapse>
            @can('documents.view')
                <a href="{{ route('documents.index') }}" class="{{ $linkBase }} {{ request()->routeIs('documents.*') ? $linkActive : $linkInactive }}">
                    Justificatifs
                </a>
            @endcan
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'reporting' ? null : 'reporting'">
            Reporting
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'reporting' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'reporting'" x-collapse>
            @can('reports.view')
                <a href="{{ route('import-export.index') }}" class="{{ $linkBase }} {{ request()->routeIs('import-export.*') ? $linkActive : $linkInactive }}">
                    Import/Export
                </a>
            @endcan
            @can('reports.view')
                <a href="{{ route('reports.index') }}" class="{{ $linkBase }} {{ request()->routeIs('reports.*') ? $linkActive : $linkInactive }}">
                    Rapports
                </a>
            @endcan
            @can('audit.view')
                <a href="{{ route('audit.index') }}" class="{{ $linkBase }} {{ request()->routeIs('audit.*') ? $linkActive : $linkInactive }}">
                    Audit
                </a>
            @endcan
            <a href="{{ route('import-export.export-pdf') }}" class="{{ $linkBase }} {{ request()->routeIs('import-export.export-pdf') ? $linkActive : $linkInactive }}">
                Exports PDF
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-white/5">
        <button type="button" class="w-full flex items-center justify-between px-4 py-3 text-left text-xs uppercase tracking-[0.3em] text-white/70" @click="open = open === 'admin' ? null : 'admin'">
            Administration
            <svg class="h-4 w-4 text-white/60 transition" :class="{ 'rotate-180': open === 'admin' }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>
        <div class="px-2 pb-3 space-y-1" x-show="open === 'admin'" x-collapse>
            @can('structures.view')
                <a href="{{ route('structures.index') }}" class="{{ $linkBase }} {{ request()->routeIs('structures.*') ? $linkActive : $linkInactive }}">
                    Structures
                </a>
            @endcan
            <a href="{{ route('admin.users.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.users.*') ? $linkActive : $linkInactive }}">
                Utilisateurs
            </a>
            <a href="{{ route('admin.roles.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.roles.*') ? $linkActive : $linkInactive }}">
                Roles & permissions
            </a>
            <a href="{{ route('admin.settings.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.settings.*') ? $linkActive : $linkInactive }}">
                Parametres
            </a>
        </div>
    </div>
</nav>
