<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStructureRequest;
use App\Http\Requests\UpdateStructureRequest;
use App\Models\Structure;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StructureController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Structure::class, 'structure');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $structuresQuery = Structure::query()
            ->with('parent')
            ->orderBy('nom');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $structuresQuery->where('id', $user->structure_id);
        }
        $structures = $structuresQuery->paginate(20);

        return view('structures.index', compact('structures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $parentsQuery = Structure::query()->orderBy('nom');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $parentsQuery->where('id', $user->structure_id);
        }
        $parents = $parentsQuery->get();

        return view('structures.create', compact('parents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStructureRequest $request): RedirectResponse
    {
        $structure = Structure::create($request->validated());

        return redirect()
            ->route('structures.show', $structure)
            ->with('status', 'Structure creee.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Structure $structure): View
    {
        $structure->load('parent', 'children');

        return view('structures.show', compact('structure'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Structure $structure): View
    {
        $parentsQuery = Structure::query()
            ->where('id', '!=', $structure->id)
            ->orderBy('nom');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $parentsQuery->where('id', $user->structure_id);
        }
        $parents = $parentsQuery->get();

        return view('structures.edit', compact('structure', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStructureRequest $request, Structure $structure): RedirectResponse
    {
        $structure->update($request->validated());

        return redirect()
            ->route('structures.show', $structure)
            ->with('status', 'Structure mise a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Structure $structure): RedirectResponse
    {
        $structure->delete();

        return redirect()
            ->route('structures.index')
            ->with('status', 'Structure supprimee.');
    }
}
