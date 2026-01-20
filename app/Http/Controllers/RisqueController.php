<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRisqueRequest;
use App\Http\Requests\UpdateRisqueRequest;
use App\Models\PapElement;
use App\Models\Risque;
use App\Models\Structure;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RisqueController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Risque::class, 'risque');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Risque::query()->with('papElement');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $query->whereHas('papElement', function ($q) use ($user) {
                $q->where('responsable_structure_id', $user->structure_id);
            });
        }

        if ($papElementId = request('pap_element_id')) {
            $query->where('pap_element_id', $papElementId);
        }
        if ($criticite = request('criticite')) {
            $query->where('criticite', $criticite);
        }

        $risques = $query->orderByDesc('id')->paginate(20);
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['AXE', 'P', 'SP', 'A'])
            ->orderBy('code');
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('risques.index', compact('risques', 'elements'));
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
        $elements = $elementsQuery->get();

        return view('risques.create', compact('elements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRisqueRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            $element = PapElement::query()->find($request->input('pap_element_id'));
            if (!$element || (int) $element->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $risque = Risque::create($request->validated());

        return redirect()
            ->route('risques.show', $risque)
            ->with('status', 'Risque cree.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Risque $risque): View
    {
        $risque->load('papElement', 'mitigations.responsableStructure');
        $structuresQuery = Structure::query()->orderBy('nom');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $structuresQuery->where('id', $user->structure_id);
        }
        $structures = $structuresQuery->get();

        return view('risques.show', compact('risque', 'structures'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Risque $risque): View
    {
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['AXE', 'P', 'SP', 'A'])
            ->orderBy('code');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('risques.edit', compact('risque', 'elements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRisqueRequest $request, Risque $risque): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $risque->papElement?->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $risque->update($request->validated());

        return redirect()
            ->route('risques.show', $risque)
            ->with('status', 'Risque mis a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Risque $risque): RedirectResponse
    {
        $risque->delete();

        return redirect()
            ->route('risques.index')
            ->with('status', 'Risque supprime.');
    }
}
