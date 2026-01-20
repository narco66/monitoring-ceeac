<?php

namespace App\Http\Controllers;

use App\Models\BudgetLigne;
use App\Models\ExecutionBudgetaire;
use App\Models\Indicateur;
use App\Models\PapElement;
use App\Models\Planning;
use App\Models\Risque;
use App\Models\Structure;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        request()->validate([
            'annee_pap_id' => ['nullable', 'exists:annee_paps,id'],
            'structure_id' => ['nullable', 'exists:structures,id'],
            'seuil_vigilance' => ['nullable', 'integer', 'min:1', 'max:365'],
            'seuil_critique' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $anneePapId = request('annee_pap_id');
        $structureId = request('structure_id');
        $seuilVigilance = (int) request('seuil_vigilance', 7);
        $seuilCritique = (int) request('seuil_critique', 30);
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $structureId = $user->structure_id;
        }

        if (!$anneePapId) {
            $anneePapId = \App\Models\AnneePap::query()
                ->whereHas('papElements')
                ->orderByDesc('annee')
                ->value('id');

            if (!$anneePapId) {
                $anneePapId = \App\Models\AnneePap::query()
                    ->orderByDesc('annee')
                    ->value('id');
            }
        }

        $filterPap = function ($q) use ($anneePapId, $structureId) {
            if ($anneePapId) {
                $q->where('annee_pap_id', $anneePapId);
            }
            if ($structureId) {
                $q->where('responsable_structure_id', $structureId);
            }
        };

        $totalElements = PapElement::query()->where($filterPap)->count();
        $totalActivites = PapElement::query()->where($filterPap)->where('niveau', 'A')->count();
        $totalTaches = PapElement::query()->where($filterPap)->where('niveau', 'TACHE')->count();

        $budgetsTotal = BudgetLigne::query()
            ->whereHas('papElement', $filterPap)
            ->sum('budget_total');
        $budgetCeeac = BudgetLigne::query()
            ->whereHas('papElement', $filterPap)
            ->sum('budget_ceeac');
        $budgetPartenaires = BudgetLigne::query()
            ->whereHas('papElement', $filterPap)
            ->sum('budget_partenaires');

        $decaissements = ExecutionBudgetaire::query()
            ->where('type', 'DECAISSEMENT')
            ->whereHas('budgetLigne.papElement', $filterPap)
            ->sum('montant');
        $tauxExecution = $budgetsTotal > 0 ? round(($decaissements / $budgetsTotal) * 100, 2) : null;

        $indicateursTotal = Indicateur::query()
            ->whereHas('papElement', $filterPap)
            ->count();
        $indicateursAjour = Indicateur::query()
            ->whereHas('papElement', $filterPap)
            ->whereHas('valeurs', function ($q) {
                $q->where('type_valeur', 'REALISATION');
            })
            ->count();
        $indicateursManquants = max($indicateursTotal - $indicateursAjour, 0);

        $risquesCritiques = Risque::query()
            ->where('criticite', 'CRITIQUE')
            ->whereHas('papElement', $filterPap)
            ->count();

        $retards = Planning::query()
            ->where('date_fin', '<', now()->toDateString())
            ->where('progression', '<', 100)
            ->whereHas('papElement', $filterPap)
            ->with('papElement')
            ->orderBy('date_fin')
            ->limit(10)
            ->get();

        $retards = $retards->map(function ($planning) use ($seuilVigilance, $seuilCritique) {
            $daysLate = Carbon::parse($planning->date_fin)->diffInDays(now());
            $niveau = 'NORMAL';
            if ($daysLate >= $seuilCritique) {
                $niveau = 'CRITIQUE';
            } elseif ($daysLate >= $seuilVigilance) {
                $niveau = 'VIGILANCE';
            }

            $planning->days_late = $daysLate;
            $planning->niveau_alerte = $niveau;

            return $planning;
        });

        if ($retards->isEmpty()) {
            $retards = Planning::query()
                ->where('date_fin', '>=', now()->toDateString())
                ->whereHas('papElement', $filterPap)
                ->with('papElement')
                ->orderBy('date_fin')
                ->limit(10)
                ->get()
                ->map(function ($planning) {
                    $planning->days_late = 0;
                    $planning->niveau_alerte = 'NORMAL';
                    return $planning;
                });
        }

        $alertCounts = [
            'vigilance' => $retards->where('niveau_alerte', 'VIGILANCE')->count(),
            'critique' => $retards->where('niveau_alerte', 'CRITIQUE')->count(),
        ];

        $structures = Structure::query()
            ->when($user && !$user->hasGlobalAccess(), function ($q) use ($user) {
                $q->where('id', $user->structure_id);
            })
            ->orderBy('nom')
            ->get();

        $elements = PapElement::query()
            ->when($anneePapId, function ($q) use ($anneePapId) {
                $q->where('annee_pap_id', $anneePapId);
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->where('responsable_structure_id', $structureId);
            })
            ->get(['id', 'parent_id', 'niveau', 'code', 'libelle']);

        $elementsById = $elements->keyBy('id');
        $childrenByParent = [];
        foreach ($elements as $element) {
            $childrenByParent[$element->parent_id ?? 0][] = $element;
        }

        $findAncestor = function ($elementId, string $targetNiveau) use ($elementsById) {
            $current = $elementsById->get($elementId);
            while ($current) {
                if ($current->niveau === $targetNiveau) {
                    return $current;
                }
                $current = $current->parent_id ? $elementsById->get($current->parent_id) : null;
            }
            return null;
        };

        $axes = $elements->where('niveau', 'AXE');
        $produits = $elements->where('niveau', 'P');

        $budgetParAxe = [];
        $budgetParProduit = [];
        $activitesParAxe = [];
        $activitesParProduit = [];

        $budgets = BudgetLigne::query()
            ->whereIn('pap_element_id', $elements->pluck('id'))
            ->get(['pap_element_id', 'budget_total']);

        foreach ($budgets as $budget) {
            $axe = $findAncestor($budget->pap_element_id, 'AXE');
            if ($axe) {
                $budgetParAxe[$axe->id] = ($budgetParAxe[$axe->id] ?? 0) + $budget->budget_total;
            }
            $produit = $findAncestor($budget->pap_element_id, 'P');
            if ($produit) {
                $budgetParProduit[$produit->id] = ($budgetParProduit[$produit->id] ?? 0) + $budget->budget_total;
            }
        }

        $activites = $elements->where('niveau', 'A');
        foreach ($activites as $activite) {
            $axe = $findAncestor($activite->id, 'AXE');
            if ($axe) {
                $activitesParAxe[$axe->id] = ($activitesParAxe[$axe->id] ?? 0) + 1;
            }
            $produit = $findAncestor($activite->id, 'P');
            if ($produit) {
                $activitesParProduit[$produit->id] = ($activitesParProduit[$produit->id] ?? 0) + 1;
            }
        }

        $chartBudgetParAxe = [
            'labels' => $axes->map(fn ($axe) => $axe->code)->values(),
            'data' => $axes->map(fn ($axe) => round((float) ($budgetParAxe[$axe->id] ?? 0), 2))->values(),
        ];
        $chartActivitesParProduit = [
            'labels' => $produits->map(fn ($p) => $p->code)->values(),
            'data' => $produits->map(fn ($p) => (int) ($activitesParProduit[$p->id] ?? 0))->values(),
        ];

        $directionStats = Structure::query()
            ->when($structureId, function ($q) use ($structureId) {
                $q->where('id', $structureId);
            })
            ->withCount(['papElements as activites_count' => function ($q) use ($anneePapId) {
                $q->where('niveau', 'A');
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            }])
            ->withCount(['papElements as taches_count' => function ($q) use ($anneePapId) {
                $q->where('niveau', 'TACHE');
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            }])
            ->get();

        $budgetsParStructure = BudgetLigne::query()
            ->join('pap_elements', 'pap_elements.id', '=', 'budget_lignes.pap_element_id')
            ->when($anneePapId, function ($q) use ($anneePapId) {
                $q->where('pap_elements.annee_pap_id', $anneePapId);
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->where('pap_elements.responsable_structure_id', $structureId);
            })
            ->selectRaw('pap_elements.responsable_structure_id as structure_id, sum(budget_lignes.budget_total) as total')
            ->groupBy('pap_elements.responsable_structure_id')
            ->pluck('total', 'structure_id');

        $decaissementsParStructure = ExecutionBudgetaire::query()
            ->join('budget_lignes', 'budget_lignes.id', '=', 'execution_budgetaires.budget_ligne_id')
            ->join('pap_elements', 'pap_elements.id', '=', 'budget_lignes.pap_element_id')
            ->where('execution_budgetaires.type', 'DECAISSEMENT')
            ->when($anneePapId, function ($q) use ($anneePapId) {
                $q->where('pap_elements.annee_pap_id', $anneePapId);
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->where('pap_elements.responsable_structure_id', $structureId);
            })
            ->selectRaw('pap_elements.responsable_structure_id as structure_id, sum(execution_budgetaires.montant) as total')
            ->groupBy('pap_elements.responsable_structure_id')
            ->pluck('total', 'structure_id');

        $directionWidgets = $directionStats->map(function ($structure) use ($budgetsParStructure, $decaissementsParStructure) {
            $budget = (float) ($budgetsParStructure[$structure->id] ?? 0);
            $decaissement = (float) ($decaissementsParStructure[$structure->id] ?? 0);
            $taux = $budget > 0 ? round(($decaissement / $budget) * 100, 2) : null;

            return [
                'id' => $structure->id,
                'nom' => $structure->nom,
                'activites' => $structure->activites_count,
                'taches' => $structure->taches_count,
                'budget' => $budget,
                'decaissement' => $decaissement,
                'taux' => $taux,
            ];
        })->filter(function ($item) {
            return $item['activites'] > 0
                || $item['taches'] > 0
                || $item['budget'] > 0
                || $item['decaissement'] > 0;
        })->values();

        $execByType = ExecutionBudgetaire::query()
            ->whereHas('budgetLigne.papElement', $filterPap)
            ->selectRaw('type, sum(montant) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $risquesByCriticite = Risque::query()
            ->whereHas('papElement', $filterPap)
            ->selectRaw('criticite, count(*) as total')
            ->groupBy('criticite')
            ->pluck('total', 'criticite');

        $chartBudgetSources = [
            'labels' => ['CEEAC', 'Partenaires'],
            'data' => [round($budgetCeeac, 2), round($budgetPartenaires, 2)],
        ];
        $chartBudgetSourcesHasData = array_sum($chartBudgetSources['data']) > 0;
        $chartExecution = [
            'labels' => ['PREVISION', 'ENGAGEMENT', 'DECAISSEMENT'],
            'data' => [
                round((float) ($execByType['PREVISION'] ?? 0), 2),
                round((float) ($execByType['ENGAGEMENT'] ?? 0), 2),
                round((float) ($execByType['DECAISSEMENT'] ?? 0), 2),
            ],
        ];
        $chartExecutionHasData = array_sum($chartExecution['data']) > 0;
        $chartRisques = [
            'labels' => ['FAIBLE', 'MOYENNE', 'CRITIQUE'],
            'data' => [
                (int) ($risquesByCriticite['FAIBLE'] ?? 0),
                (int) ($risquesByCriticite['MOYENNE'] ?? 0),
                (int) ($risquesByCriticite['CRITIQUE'] ?? 0),
            ],
        ];
        $chartRisquesHasData = array_sum($chartRisques['data']) > 0;
        $chartIndicateurs = [
            'labels' => ['Renseignes', 'Non renseignes'],
            'data' => [$indicateursAjour, $indicateursManquants],
        ];
        $chartIndicateursHasData = array_sum($chartIndicateurs['data']) > 0;

        if ($chartBudgetParAxe['labels']->isEmpty()) {
            $chartBudgetParAxe = ['labels' => ['Aucun'], 'data' => [0]];
        }
        if ($chartActivitesParProduit['labels']->isEmpty()) {
            $chartActivitesParProduit = ['labels' => ['Aucun'], 'data' => [0]];
        }
        $chartBudgetParAxeHasData = array_sum(
            is_array($chartBudgetParAxe['data']) ? $chartBudgetParAxe['data'] : $chartBudgetParAxe['data']->all()
        ) > 0;
        $chartActivitesParProduitHasData = array_sum(
            is_array($chartActivitesParProduit['data']) ? $chartActivitesParProduit['data'] : $chartActivitesParProduit['data']->all()
        ) > 0;

        return view('dashboards.index', [
            'anneePapId' => $anneePapId,
            'structureId' => $structureId,
            'seuilVigilance' => $seuilVigilance,
            'seuilCritique' => $seuilCritique,
            'structures' => $structures,
            'totalElements' => $totalElements,
            'totalActivites' => $totalActivites,
            'totalTaches' => $totalTaches,
            'budgetsTotal' => $budgetsTotal,
            'budgetCeeac' => $budgetCeeac,
            'budgetPartenaires' => $budgetPartenaires,
            'decaissements' => $decaissements,
            'tauxExecution' => $tauxExecution,
            'indicateursAjour' => $indicateursAjour,
            'indicateursTotal' => $indicateursTotal,
            'risquesCritiques' => $risquesCritiques,
            'retards' => $retards,
            'alertCounts' => $alertCounts,
            'directionWidgets' => $directionWidgets,
            'chartBudgetSources' => $chartBudgetSources,
            'chartExecution' => $chartExecution,
            'chartRisques' => $chartRisques,
            'chartIndicateurs' => $chartIndicateurs,
            'chartBudgetParAxe' => $chartBudgetParAxe,
            'chartActivitesParProduit' => $chartActivitesParProduit,
            'chartBudgetSourcesHasData' => $chartBudgetSourcesHasData,
            'chartExecutionHasData' => $chartExecutionHasData,
            'chartRisquesHasData' => $chartRisquesHasData,
            'chartIndicateursHasData' => $chartIndicateursHasData,
            'chartBudgetParAxeHasData' => $chartBudgetParAxeHasData,
            'chartActivitesParProduitHasData' => $chartActivitesParProduitHasData,
            'anneesPap' => \App\Models\AnneePap::query()
                ->when($user && !$user->hasGlobalAccess(), function ($query) use ($user) {
                    $query->whereHas('papElements', function ($sub) use ($user) {
                        $sub->where('responsable_structure_id', $user->structure_id);
                    });
                })
                ->orderByDesc('annee')
                ->get(),
        ]);
    }
}
