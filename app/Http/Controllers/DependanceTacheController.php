<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDependanceTacheRequest;
use App\Models\DependanceTache;
use App\Models\PapElement;
use Illuminate\Http\RedirectResponse;

class DependanceTacheController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:planning.update');
    }

    public function store(StoreDependanceTacheRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $source = PapElement::find($data['source_tache_id']);
        $cible = PapElement::find($data['cible_tache_id']);

        if (!$source || !$cible || $source->niveau !== 'TACHE' || $cible->niveau !== 'TACHE') {
            return redirect()->back()->with('status', 'Seules les taches peuvent etre liees.');
        }

        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $source->responsable_structure_id !== (int) $user->structure_id
                || (int) $cible->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
        }

        DependanceTache::create($data);

        return redirect()->back()->with('status', 'Dependance ajoutee.');
    }

    public function destroy(DependanceTache $dependanceTache): RedirectResponse
    {
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $dependanceTache->loadMissing('sourceTache', 'cibleTache');
            $sourceStructure = $dependanceTache->sourceTache?->responsable_structure_id;
            $cibleStructure = $dependanceTache->cibleTache?->responsable_structure_id;
            if ((int) $sourceStructure !== (int) $user->structure_id
                || (int) $cibleStructure !== (int) $user->structure_id) {
                abort(403);
            }
        }

        $dependanceTache->delete();

        return redirect()->back()->with('status', 'Dependance supprimee.');
    }
}
