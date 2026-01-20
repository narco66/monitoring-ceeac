<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnneePapRequest;
use App\Http\Requests\UpdateAnneePapRequest;
use App\Models\AnneePap;
use App\Models\JournalAudit;
use App\Models\WorkflowHistorique;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnneePapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(AnneePap::class, 'anneePap');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $annees = AnneePap::query()
            ->orderByDesc('annee')
            ->paginate(15);

        return view('annee_paps.index', compact('annees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('annee_paps.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAnneePapRequest $request): RedirectResponse
    {
        $anneePap = AnneePap::create($request->validated());

        return redirect()
            ->route('annee-paps.show', $anneePap)
            ->with('status', 'Annee PAP creee.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AnneePap $anneePap): View
    {
        return view('annee_paps.show', compact('anneePap'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AnneePap $anneePap): View
    {
        return view('annee_paps.edit', compact('anneePap'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAnneePapRequest $request, AnneePap $anneePap): RedirectResponse
    {
        if ($anneePap->statut === 'ARCHIVEE') {
            abort(403);
        }

        $anneePap->update($request->validated());

        return redirect()
            ->route('annee-paps.show', $anneePap)
            ->with('status', 'Annee PAP mise a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AnneePap $anneePap): RedirectResponse
    {
        $anneePap->delete();

        return redirect()
            ->route('annee-paps.index')
            ->with('status', 'Annee PAP supprimee.');
    }

    public function cloturer(AnneePap $anneePap): RedirectResponse
    {
        $this->authorize('validate', $anneePap);

        $ancien = $anneePap->statut;
        $anneePap->update(['statut' => 'CLOTUREE']);
        $this->logWorkflow($anneePap, $ancien, 'CLOTUREE', 'Cloture de l annee PAP.');
        JournalAudit::logAction('VALIDATE', AnneePap::class, $anneePap->id, ['statut' => $ancien], ['statut' => 'CLOTUREE']);

        return redirect()
            ->route('annee-paps.show', $anneePap)
            ->with('status', 'Annee PAP cloturee.');
    }

    public function archiver(AnneePap $anneePap): RedirectResponse
    {
        $this->authorize('validate', $anneePap);

        $ancien = $anneePap->statut;
        $anneePap->update(['statut' => 'ARCHIVEE']);
        $this->logWorkflow($anneePap, $ancien, 'ARCHIVEE', 'Archivage de l annee PAP.');
        JournalAudit::logAction('LOCK', AnneePap::class, $anneePap->id, ['statut' => $ancien], ['statut' => 'ARCHIVEE']);

        return redirect()
            ->route('annee-paps.show', $anneePap)
            ->with('status', 'Annee PAP archivee.');
    }

    private function logWorkflow(AnneePap $anneePap, string $etatAvant, string $etatApres, string $commentaire): void
    {
        WorkflowHistorique::create([
            'objet_type' => AnneePap::class,
            'objet_id' => $anneePap->id,
            'etat_avant' => $etatAvant,
            'etat_apres' => $etatApres,
            'commentaire' => $commentaire,
            'user_id' => auth()->id(),
        ]);
    }
}
