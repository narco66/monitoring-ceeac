<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIndicateurRequest;
use App\Http\Requests\UpdateIndicateurRequest;
use App\Models\Indicateur;
use App\Services\WorkflowService;
use App\Support\WorkflowState;
use App\Models\PapElement;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndicateurController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
        $this->middleware('auth');
        $this->authorizeResource(Indicateur::class, 'indicateur');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Indicateur::query()->with('papElement', 'responsableStructure');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $query->where('responsable_structure_id', $user->structure_id);
        }

        if ($papElementId = request('pap_element_id')) {
            $query->where('pap_element_id', $papElementId);
        }

        $indicateurs = $query->orderBy('libelle')->paginate(20);
        $elementsQuery = PapElement::query()->orderBy('code');
        $structuresQuery = Structure::query()->orderBy('nom');
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
            $structuresQuery->where('id', $user->structure_id);
        }
        $elements = $elementsQuery->get();
        $structures = $structuresQuery->get();

        return view('indicateurs.index', compact('indicateurs', 'elements', 'structures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $elementsQuery = PapElement::query()->orderBy('code');
        $structuresQuery = Structure::query()->orderBy('nom');
        $usersQuery = User::query()->orderBy('name');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
            $structuresQuery->where('id', $user->structure_id);
            $usersQuery->where('structure_id', $user->structure_id);
        }

        $elements = $elementsQuery->get();
        $structures = $structuresQuery->get();
        $users = $usersQuery->get();

        return view('indicateurs.create', compact('elements', 'structures', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIndicateurRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $request->input('responsable_structure_id') !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $data = $request->validated();
        $data['statut'] = WorkflowState::DRAFT;
        $indicateur = Indicateur::create($data);
        $this->workflowService->ensureVersion($indicateur, $user?->id);

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with('status', 'Indicateur cree.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Indicateur $indicateur): View
    {
        $indicateur->load([
            'papElement',
            'responsableStructure',
            'documentLiens.document',
            'valeurs' => function ($query) {
                $query->orderBy('type_valeur')->orderBy('periode_ref');
            },
        ]);

        $baseline = $indicateur->baseline();
        $cible = $indicateur->cible();
        $realisation = $indicateur->derniereRealisation();
        $taux = null;

        if ($cible && $cible->valeur_numerique && $realisation && $realisation->valeur_numerique) {
            $taux = round(($realisation->valeur_numerique / $cible->valeur_numerique) * 100, 2);
        }

        return view('indicateurs.show', compact('indicateur', 'baseline', 'cible', 'realisation', 'taux'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Indicateur $indicateur): View
    {
        $elementsQuery = PapElement::query()->orderBy('code');
        $structuresQuery = Structure::query()->orderBy('nom');
        $usersQuery = User::query()->orderBy('name');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
            $structuresQuery->where('id', $user->structure_id);
            $usersQuery->where('structure_id', $user->structure_id);
        }

        $elements = $elementsQuery->get();
        $structures = $structuresQuery->get();
        $users = $usersQuery->get();

        return view('indicateurs.edit', compact('indicateur', 'elements', 'structures', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIndicateurRequest $request, Indicateur $indicateur): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $indicateur->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
            if ((int) $request->input('responsable_structure_id') !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $indicateur->update($request->validated());

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with('status', 'Indicateur mis a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Indicateur $indicateur): RedirectResponse
    {
        $indicateur->delete();

        return redirect()
            ->route('indicateurs.index')
            ->with('status', 'Indicateur supprime.');
    }

    public function submitWorkflow(Indicateur $indicateur): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $indicateur,
            WorkflowState::SUBMITTED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function reviewWorkflow(Indicateur $indicateur): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $indicateur,
            WorkflowState::IN_REVIEW,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function validateWorkflow(Indicateur $indicateur): RedirectResponse
    {
        $baseline = $indicateur->valeurs()->where('type_valeur', 'BASELINE_N_1')->exists();
        if (!$baseline) {
            return redirect()
                ->route('indicateurs.show', $indicateur)
                ->with('error', 'Validation refusee: baseline N-1 obligatoire.');
        }

        $result = $this->workflowService->transition(
            $indicateur,
            WorkflowState::VALIDATED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function lockWorkflow(Indicateur $indicateur): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $indicateur,
            WorkflowState::LOCKED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function requestRectification(Indicateur $indicateur): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $indicateur,
            WorkflowState::RECTIFICATION_REQUESTED,
            request('commentaire'),
            request('justification')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function validateRectification(Indicateur $indicateur): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $indicateur,
            WorkflowState::RECTIFIED,
            request('commentaire')
        );

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with('status', $result['message']);
    }
}
