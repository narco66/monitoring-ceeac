<?php

namespace App\Http\Controllers;

use App\Models\AnneePap;
use App\Models\BudgetLigne;
use App\Models\ExecutionBudgetaire;
use App\Models\Indicateur;
use App\Models\PapElement;
use App\Models\Risque;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:reports.view');
    }

    public function index(): View
    {
        $anneesQuery = AnneePap::query()->orderByDesc('annee');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $anneesQuery->whereHas('papElements', function ($query) use ($user) {
                $query->where('responsable_structure_id', $user->structure_id);
            });
        }
        $annees = $anneesQuery->get();

        return view('reports.index', compact('annees'));
    }

    public function rapport(Request $request): View
    {
        $request->validate([
            'annee_pap_id' => ['nullable', 'exists:annee_paps,id'],
            'periode_type' => ['nullable', 'in:MOIS,TRIMESTRE,ANNEE'],
            'periode_ref' => ['nullable', 'string', 'max:20'],
        ]);

        $anneePapId = $request->input('annee_pap_id');
        $periodeType = $request->input('periode_type', 'TRIMESTRE');
        $periodeRef = $request->input('periode_ref');
        $user = $request->user();
        $structureId = $user && !$user->hasGlobalAccess() ? $user->structure_id : null;

        $budgetsTotal = BudgetLigne::query()
            ->whereHas('papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->whereHas('papElement', function ($query) use ($structureId) {
                    $query->where('responsable_structure_id', $structureId);
                });
            })
            ->sum('budget_total');

        $decaissements = ExecutionBudgetaire::query()
            ->where('type', 'DECAISSEMENT')
            ->whereHas('budgetLigne.papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->whereHas('budgetLigne.papElement', function ($query) use ($structureId) {
                    $query->where('responsable_structure_id', $structureId);
                });
            })
            ->sum('montant');

        $tauxExecution = $budgetsTotal > 0 ? round(($decaissements / $budgetsTotal) * 100, 2) : null;

        $indicateurs = Indicateur::query()
            ->with('valeurs', 'papElement')
            ->whereHas('papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->where('responsable_structure_id', $structureId);
            })
            ->paginate(100)
            ->withQueryString();

        $risquesCritiques = Risque::query()
            ->where('criticite', 'CRITIQUE')
            ->whereHas('papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->whereHas('papElement', function ($query) use ($structureId) {
                    $query->where('responsable_structure_id', $structureId);
                });
            })
            ->count();

        return view('reports.rapport', [
            'anneePapId' => $anneePapId,
            'periodeType' => $periodeType,
            'periodeRef' => $periodeRef,
            'budgetsTotal' => $budgetsTotal,
            'decaissements' => $decaissements,
            'tauxExecution' => $tauxExecution,
            'indicateurs' => $indicateurs,
            'risquesCritiques' => $risquesCritiques,
        ]);
    }

    public function rapportPdf(Request $request): Response
    {
        $request->validate([
            'annee_pap_id' => ['nullable', 'exists:annee_paps,id'],
            'periode_type' => ['nullable', 'in:MOIS,TRIMESTRE,ANNEE'],
            'periode_ref' => ['nullable', 'string', 'max:20'],
        ]);

        $anneePapId = $request->input('annee_pap_id');
        $periodeType = $request->input('periode_type', 'TRIMESTRE');
        $periodeRef = $request->input('periode_ref');
        $user = $request->user();
        $structureId = $user && !$user->hasGlobalAccess() ? $user->structure_id : null;

        $budgetsTotal = BudgetLigne::query()
            ->whereHas('papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->whereHas('papElement', function ($query) use ($structureId) {
                    $query->where('responsable_structure_id', $structureId);
                });
            })
            ->sum('budget_total');

        $decaissements = ExecutionBudgetaire::query()
            ->where('type', 'DECAISSEMENT')
            ->whereHas('budgetLigne.papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->whereHas('budgetLigne.papElement', function ($query) use ($structureId) {
                    $query->where('responsable_structure_id', $structureId);
                });
            })
            ->sum('montant');

        $tauxExecution = $budgetsTotal > 0 ? round(($decaissements / $budgetsTotal) * 100, 2) : null;

        $indicateurs = Indicateur::query()
            ->with('valeurs', 'papElement')
            ->whereHas('papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->where('responsable_structure_id', $structureId);
            })
            ->get();

        $risquesCritiques = Risque::query()
            ->where('criticite', 'CRITIQUE')
            ->whereHas('papElement', function ($q) use ($anneePapId) {
                if ($anneePapId) {
                    $q->where('annee_pap_id', $anneePapId);
                }
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->whereHas('papElement', function ($query) use ($structureId) {
                    $query->where('responsable_structure_id', $structureId);
                });
            })
            ->count();

        $pdf = Pdf::loadView('reports.rapport_pdf', [
            'anneePapId' => $anneePapId,
            'periodeType' => $periodeType,
            'periodeRef' => $periodeRef,
            'budgetsTotal' => $budgetsTotal,
            'decaissements' => $decaissements,
            'tauxExecution' => $tauxExecution,
            'indicateurs' => $indicateurs,
            'risquesCritiques' => $risquesCritiques,
        ]);

        return $pdf->download('rapport_institutionnel.pdf');
    }
}
