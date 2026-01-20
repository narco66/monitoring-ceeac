<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlanningRequest;
use App\Http\Requests\UpdatePlanningRequest;
use App\Models\AnneePap;
use App\Models\PapElement;
use App\Models\Planning;
use App\Models\DocumentLien;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlanningController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Planning::class, 'planning');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Planning::query()->with('papElement');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $query->whereHas('papElement', function ($q) use ($user) {
                $q->where('responsable_structure_id', $user->structure_id);
            });
        }

        if ($annee = request('annee_pap_id')) {
            $query->whereHas('papElement', function ($q) use ($annee) {
                $q->where('annee_pap_id', $annee);
            });
        }
        if ($niveau = request('niveau')) {
            $query->whereHas('papElement', function ($q) use ($niveau) {
                $q->where('niveau', $niveau);
            });
        }

        $plannings = $query
            ->whereNotNull('date_debut')
            ->whereNotNull('date_fin')
            ->orderBy('date_debut')
            ->paginate(20);
        $anneesQuery = AnneePap::query()->orderByDesc('annee');
        if ($user && !$user->hasGlobalAccess()) {
            $anneesQuery->whereHas('papElements', function ($query) use ($user) {
                $query->where('responsable_structure_id', $user->structure_id);
            });
        }
        $annees = $anneesQuery->get();
        $viewMode = $this->resolveViewMode(request('echelle'), request('vue'));

        return view('planning.index', compact('plannings', 'annees', 'viewMode'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['A', 'TACHE'])
            ->orderBy('code');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('planning.create', compact('elements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePlanningRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            $element = PapElement::query()->find($request->input('pap_element_id'));
            if (!$element || (int) $element->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
        }

        if ($request->input('statut_execution') === 'ACHEVEE') {
            $hasDoc = DocumentLien::query()
                ->where('pap_element_id', $request->input('pap_element_id'))
                ->exists();
            if (!$hasDoc) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('status', 'Impossible de declarer acheve sans justificatif GED.');
            }
        }

        $planning = Planning::create($request->validated());

        return redirect()
            ->route('planning.show', $planning)
            ->with('status', 'Planning cree.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Planning $planning): View
    {
        $planning->load('papElement');

        return view('planning.show', compact('planning'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Planning $planning): View
    {
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['A', 'TACHE'])
            ->orderBy('code');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('planning.edit', compact('planning', 'elements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePlanningRequest $request, Planning $planning): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $planning->papElement?->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
        }

        if ($request->input('statut_execution') === 'ACHEVEE') {
            $hasDoc = DocumentLien::query()
                ->where('pap_element_id', $planning->pap_element_id)
                ->exists();
            if (!$hasDoc) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('status', 'Impossible de declarer acheve sans justificatif GED.');
            }
        }

        $planning->update($request->validated());

        return redirect()
            ->route('planning.show', $planning)
            ->with('status', 'Planning mis a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Planning $planning): RedirectResponse
    {
        $planning->delete();

        return redirect()
            ->route('planning.index')
            ->with('status', 'Planning supprime.');
    }

    private function resolveViewMode(?string $echelle, ?string $vue): string
    {
        $map = [
            'jour' => 'Day',
            'semaine' => 'Week',
            'mois' => 'Month',
            'trimestre' => 'Quarter Day',
            'annee' => 'Year',
            'annuel' => 'Year',
        ];

        if ($echelle && isset($map[$echelle])) {
            return $map[$echelle];
        }
        if ($vue && isset($map[$vue])) {
            return $map[$vue];
        }

        return 'Month';
    }
}
