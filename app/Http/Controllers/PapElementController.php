<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePapElementRequest;
use App\Http\Requests\UpdatePapElementRequest;
use App\Services\WorkflowService;
use App\Support\WorkflowState;
use App\Models\AnneePap;
use App\Models\PapElement;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PapElementController extends Controller
{
    private const NIVEAUX = ['OG', 'OD', 'AXE', 'P', 'SP', 'A', 'TACHE'];

    private const PARENT_NIVEAU = [
        'OD' => 'OG',
        'AXE' => 'OD',
        'P' => 'AXE',
        'SP' => 'P',
        'A' => 'SP',
        'TACHE' => 'A',
    ];

    public function __construct(private readonly WorkflowService $workflowService)
    {
        $this->middleware('auth');
        $this->authorizeResource(PapElement::class, 'papElement');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = PapElement::query()->with('anneePap', 'responsableStructure', 'parent');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            if ($user->structure_id) {
                $query->where('responsable_structure_id', $user->structure_id);
            } else {
                $query->where('responsable_user_id', $user->id);
            }
        }

        if ($annee = request('annee_pap_id')) {
            $query->where('annee_pap_id', $annee);
        }
        if ($niveau = request('niveau')) {
            $query->where('niveau', $niveau);
        }
        if ($structure = request('responsable_structure_id')) {
            $query->where('responsable_structure_id', $structure);
        }

        $elements = $query->orderBy('annee_pap_id')->orderBy('niveau')->orderBy('ordre')->paginate(20);

        $annees = AnneePap::query()->orderByDesc('annee')->get();
        $structuresQuery = Structure::query()->orderBy('nom');
        if ($user && !$user->hasGlobalAccess()) {
            $structuresQuery->where('id', $user->structure_id);
        }
        $structures = $structuresQuery->get();

        return view('pap_elements.index', [
            'elements' => $elements,
            'annees' => $annees,
            'structures' => $structures,
            'niveaux' => self::NIVEAUX,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $annees = AnneePap::query()->orderByDesc('annee')->get();
        $structuresQuery = Structure::query()->orderBy('nom');
        $usersQuery = User::query()->orderBy('name');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $structuresQuery->where('id', $user->structure_id);
            $usersQuery->where('structure_id', $user->structure_id);
        }

        $structures = $structuresQuery->get();
        $parents = $this->parentsForNiveau(request('niveau'));
        $users = $usersQuery->get();

        return view('pap_elements.create', [
            'annees' => $annees,
            'structures' => $structures,
            'parents' => $parents,
            'niveaux' => self::NIVEAUX,
            'users' => $users,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePapElementRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $request->input('responsable_structure_id') !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $data = $request->validated();
        $data['statut'] = WorkflowState::DRAFT;
        $element = PapElement::create($data);
        $this->workflowService->ensureVersion($element, $user?->id);

        return redirect()
            ->route('pap-elements.show', $element)
            ->with('status', 'Element PAP cree.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PapElement $papElement): View
    {
        $papElement->load('anneePap', 'parent', 'children', 'responsableStructure', 'documentLiens.document');

        return view('pap_elements.show', compact('papElement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PapElement $papElement): View
    {
        $annees = AnneePap::query()->orderByDesc('annee')->get();
        $structuresQuery = Structure::query()->orderBy('nom');
        $usersQuery = User::query()->orderBy('name');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $structuresQuery->where('id', $user->structure_id);
            $usersQuery->where('structure_id', $user->structure_id);
        }

        $structures = $structuresQuery->get();
        $parents = $this->parentsForNiveau($papElement->niveau, $papElement->annee_pap_id, $papElement->id);
        $users = $usersQuery->get();

        return view('pap_elements.edit', [
            'papElement' => $papElement,
            'annees' => $annees,
            'structures' => $structures,
            'parents' => $parents,
            'niveaux' => self::NIVEAUX,
            'users' => $users,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePapElementRequest $request, PapElement $papElement): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $papElement->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
            if ((int) $request->input('responsable_structure_id') !== (int) $user->structure_id) {
                abort(403);
            }
        }

        if ($this->workflowService->isFrozen($papElement)) {
            return redirect()
                ->route('pap-elements.show', $papElement)
                ->with('error', 'Modification impossible: element valide ou verrouille.');
        }

        $papElement->update($request->validated());

        return redirect()
            ->route('pap-elements.show', $papElement)
            ->with('status', 'Element PAP mis a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PapElement $papElement): RedirectResponse
    {
        if ($this->workflowService->isFrozen($papElement)) {
            return redirect()
                ->route('pap-elements.show', $papElement)
                ->with('error', 'Suppression impossible: element valide ou verrouille.');
        }

        $papElement->delete();

        return redirect()
            ->route('pap-elements.index')
            ->with('status', 'Element PAP supprime.');
    }

    public function submitWorkflow(PapElement $papElement): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $papElement,
            WorkflowState::SUBMITTED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('pap-elements.show', $papElement)
            ->with($flashKey, $result['message']);
    }

    public function reviewWorkflow(PapElement $papElement): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $papElement,
            WorkflowState::IN_REVIEW,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('pap-elements.show', $papElement)
            ->with($flashKey, $result['message']);
    }

    public function validateWorkflow(PapElement $papElement): RedirectResponse
    {
        if ($message = $this->ensurePapElementReady($papElement, 'validation')) {
            return redirect()
                ->route('pap-elements.show', $papElement)
                ->with('error', $message);
        }

        $result = $this->workflowService->transition(
            $papElement,
            WorkflowState::VALIDATED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('pap-elements.show', $papElement)
            ->with($flashKey, $result['message']);
    }

    public function lockWorkflow(PapElement $papElement): RedirectResponse
    {
        if ($message = $this->ensurePapElementReady($papElement, 'verrouillage')) {
            return redirect()
                ->route('pap-elements.show', $papElement)
                ->with('error', $message);
        }

        $result = $this->workflowService->transition(
            $papElement,
            WorkflowState::LOCKED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('pap-elements.show', $papElement)
            ->with($flashKey, $result['message']);
    }

    public function requestRectification(PapElement $papElement): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $papElement,
            WorkflowState::RECTIFICATION_REQUESTED,
            request('commentaire'),
            request('justification')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('pap-elements.show', $papElement)
            ->with($flashKey, $result['message']);
    }

    public function validateRectification(PapElement $papElement): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $papElement,
            WorkflowState::RECTIFIED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('pap-elements.show', $papElement)
            ->with($flashKey, $result['message']);
    }

    private function ensurePapElementReady(PapElement $papElement, string $context): ?string
    {
        $prefix = $context === 'validation' ? 'Validation refusee' : 'Verrouillage refuse';

        if (in_array($papElement->niveau, ['AXE', 'P', 'SP', 'A'], true)) {
            $risques = \App\Models\Risque::query()
                ->where('pap_element_id', $papElement->id)
                ->get(['id', 'criticite']);

            if ($risques->isEmpty()) {
                return "{$prefix}: analyse de risques requise.";
            }

            $critiqueIds = $risques->where('criticite', 'CRITIQUE')->pluck('id');
            if ($critiqueIds->isNotEmpty()) {
                $mitigations = \App\Models\Mitigation::query()
                    ->whereIn('risque_id', $critiqueIds)
                    ->count();
                if ($mitigations === 0) {
                    return "{$prefix}: mitigation requise pour risques critiques.";
                }
            }
        }

        if ($papElement->niveau === 'A' || $papElement->niveau === 'TACHE') {
            $planning = \App\Models\Planning::query()
                ->where('pap_element_id', $papElement->id)
                ->first();
            if (!$planning) {
                return "{$prefix}: planning requis pour activite/tache.";
            }
            if (!$planning->periode_type) {
                return "{$prefix}: periode de planification requise.";
            }
            if ($planning->statut_execution === 'ACHEVEE') {
                $hasDoc = \App\Models\DocumentLien::where('pap_element_id', $papElement->id)->exists();
                if (!$hasDoc) {
                    return "{$prefix}: justificatif GED requis pour un element acheve.";
                }
            }
        }

        if ($papElement->niveau === 'A') {
            $hasTache = \App\Models\PapElement::query()
                ->where('parent_id', $papElement->id)
                ->where('niveau', 'TACHE')
                ->exists();
            if (!$hasTache) {
                return "{$prefix}: une activite doit comporter au moins une tache.";
            }
            $hasBudget = \App\Models\BudgetLigne::query()
                ->where('pap_element_id', $papElement->id)
                ->exists();
            if (!$hasBudget) {
                return "{$prefix}: budget requis pour une activite.";
            }
        }

        return null;
    }

    private function parentsForNiveau(?string $niveau, ?int $anneePapId = null, ?int $ignoreId = null)
    {
        if (!$niveau || $niveau === 'OG') {
            return collect();
        }

        $parentNiveau = self::PARENT_NIVEAU[$niveau] ?? null;
        if (!$parentNiveau) {
            return collect();
        }

        $query = PapElement::query()->where('niveau', $parentNiveau);
        if ($anneePapId) {
            $query->where('annee_pap_id', $anneePapId);
        }
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $query->where('responsable_structure_id', $user->structure_id);
        }

        return $query->orderBy('code')->get();
    }
}
