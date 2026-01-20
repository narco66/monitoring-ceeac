<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHypotheseRequest;
use App\Http\Requests\UpdateHypotheseRequest;
use App\Models\Hypothese;
use App\Models\PapElement;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HypotheseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Hypothese::class, 'hypothese');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Hypothese::query()->with('papElement', 'responsableStructure', 'responsableUser');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $query->where('responsable_structure_id', $user->structure_id);
        }

        if ($papElementId = request('pap_element_id')) {
            $query->where('pap_element_id', $papElementId);
        }
        if ($categorie = request('categorie')) {
            $query->where('categorie', $categorie);
        }

        $hypotheses = $query->orderByDesc('id')->paginate(20);
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['AXE', 'P', 'SP', 'A'])
            ->orderBy('code');
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('hypotheses.index', compact('hypotheses', 'elements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['AXE', 'P', 'SP', 'A'])
            ->orderBy('code');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $structuresQuery = Structure::query()->orderBy('nom');
        $usersQuery = User::query()->orderBy('name');
        if ($user && !$user->hasGlobalAccess()) {
            $structuresQuery->where('id', $user->structure_id);
            $usersQuery->where('structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();
        $structures = $structuresQuery->get();
        $users = $usersQuery->get();

        return view('hypotheses.create', compact('elements', 'structures', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHypotheseRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $request->input('responsable_structure_id') !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $hypothese = Hypothese::create($request->validated());

        return redirect()
            ->route('hypotheses.show', $hypothese)
            ->with('status', 'Hypothese creee.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hypothese $hypothese): View
    {
        $hypothese->load('papElement', 'responsableStructure', 'responsableUser');

        return view('hypotheses.show', compact('hypothese'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hypothese $hypothese): View
    {
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['AXE', 'P', 'SP', 'A'])
            ->orderBy('code');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $structuresQuery = Structure::query()->orderBy('nom');
        $usersQuery = User::query()->orderBy('name');
        if ($user && !$user->hasGlobalAccess()) {
            $structuresQuery->where('id', $user->structure_id);
            $usersQuery->where('structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();
        $structures = $structuresQuery->get();
        $users = $usersQuery->get();

        return view('hypotheses.edit', compact('hypothese', 'elements', 'structures', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHypotheseRequest $request, Hypothese $hypothese): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $hypothese->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
            if ((int) $request->input('responsable_structure_id') !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $hypothese->update($request->validated());

        return redirect()
            ->route('hypotheses.show', $hypothese)
            ->with('status', 'Hypothese mise a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hypothese $hypothese): RedirectResponse
    {
        $hypothese->delete();

        return redirect()
            ->route('hypotheses.index')
            ->with('status', 'Hypothese supprimee.');
    }
}
