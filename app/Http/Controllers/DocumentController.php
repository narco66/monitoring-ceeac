<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\Document;
use App\Models\DocumentLien;
use App\Models\Indicateur;
use App\Services\WorkflowService;
use App\Support\WorkflowState;
use App\Models\PapElement;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
        $this->middleware('auth');
        $this->authorizeResource(Document::class, 'document');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = Document::query()->with('uploader');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $query->whereHas('liens', function ($q) use ($user) {
                $q->whereHas('papElement', function ($q) use ($user) {
                    $q->where('responsable_structure_id', $user->structure_id);
                })->orWhereHas('indicateur', function ($q) use ($user) {
                    $q->where('responsable_structure_id', $user->structure_id);
                });
            });
        }

        $documents = $query->orderByDesc('id')->paginate(20);

        return view('documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['A', 'TACHE'])
            ->orderBy('code');
        $indicateursQuery = Indicateur::query()->orderBy('libelle');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
            $indicateursQuery->where('responsable_structure_id', $user->structure_id);
        }

        $elements = $elementsQuery->get();
        $indicateurs = $indicateursQuery->get();

        return view('documents.create', compact('elements', 'indicateurs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            $papElementId = $request->input('pap_element_id');
            $indicateurId = $request->input('indicateur_id');
            $structureId = $user->structure_id;

            if ($papElementId) {
                $element = PapElement::query()->find($papElementId);
                if (!$element || (int) $element->responsable_structure_id !== (int) $structureId) {
                    abort(403);
                }
            }
            if ($indicateurId) {
                $indicateur = Indicateur::query()->find($indicateurId);
                if (!$indicateur || (int) $indicateur->responsable_structure_id !== (int) $structureId) {
                    abort(403);
                }
            }
        }

        $file = $request->file('fichier');
        $path = $file->store('ged', 'local');
        $hash = hash_file('sha256', $file->getRealPath());

        try {
            DB::beginTransaction();

            $document = Document::create([
                'nom' => $file->getClientOriginalName(),
                'type_document' => $request->input('type_document'),
                'chemin_stockage' => $path,
                'hash' => $hash,
                'taille' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_by' => $request->user()->id,
                'statut' => WorkflowState::DRAFT,
            ]);
            $this->workflowService->ensureVersion($document, $user?->id);

            DocumentLien::create([
                'document_id' => $document->id,
                'pap_element_id' => $request->input('pap_element_id'),
                'indicateur_id' => $request->input('indicateur_id'),
                'periode_ref' => $request->input('periode_ref'),
                'description' => $request->input('description'),
                'lien_type' => $request->input('pap_element_id') ? DocumentLien::TYPE_PAP_ELEMENT : DocumentLien::TYPE_INDICATEUR,
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return redirect()
            ->route('documents.show', $document)
            ->with('status', 'Document charge.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document): View
    {
        $document->load('liens.papElement', 'liens.indicateur');

        return view('documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document): View
    {
        $elementsQuery = PapElement::query()
            ->whereIn('niveau', ['A', 'TACHE'])
            ->orderBy('code');
        $indicateursQuery = Indicateur::query()->orderBy('libelle');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
            $indicateursQuery->where('responsable_structure_id', $user->structure_id);
        }

        $elements = $elementsQuery->get();
        $indicateurs = $indicateursQuery->get();
        $document->load('liens');

        return view('documents.edit', compact('document', 'elements', 'indicateurs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreDocumentRequest $request, Document $document): RedirectResponse
    {
        if ($this->workflowService->isFrozen($document)) {
            return redirect()
                ->route('documents.show', $document)
                ->with('error', 'Modification impossible: document valide ou verrouille.');
        }

        $document->load('liens');
        $lien = $document->liens->first();
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            $papElementId = $request->input('pap_element_id') ?? $lien?->pap_element_id;
            $indicateurId = $request->input('indicateur_id') ?? $lien?->indicateur_id;
            $structureId = $user->structure_id;

            if ($papElementId) {
                $element = PapElement::query()->find($papElementId);
                if (!$element || (int) $element->responsable_structure_id !== (int) $structureId) {
                    abort(403);
                }
            }
            if ($indicateurId) {
                $indicateur = Indicateur::query()->find($indicateurId);
                if (!$indicateur || (int) $indicateur->responsable_structure_id !== (int) $structureId) {
                    abort(403);
                }
            }
        }

        $oldPath = $document->chemin_stockage;
        $newPath = null;
        $filePayload = null;
        $hash = null;

        if ($request->hasFile('fichier')) {
            $file = $request->file('fichier');
            $newPath = $file->store('ged', 'local');
            $hash = hash_file('sha256', $file->getRealPath());
            $filePayload = [
                'nom' => $file->getClientOriginalName(),
                'chemin_stockage' => $newPath,
                'hash' => $hash,
                'taille' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ];
        }

        try {
            DB::beginTransaction();

            if ($filePayload) {
                $document->update($filePayload + [
                    'type_document' => $request->input('type_document'),
                ]);
            } else {
                $document->update([
                    'type_document' => $request->input('type_document'),
                ]);
            }

            if ($lien) {
                $lien->update([
                    'pap_element_id' => $request->input('pap_element_id'),
                    'indicateur_id' => $request->input('indicateur_id'),
                    'periode_ref' => $request->input('periode_ref'),
                    'description' => $request->input('description'),
                    'lien_type' => $request->input('pap_element_id') ? DocumentLien::TYPE_PAP_ELEMENT : DocumentLien::TYPE_INDICATEUR,
                ]);
            } else {
                $lien = DocumentLien::create([
                    'document_id' => $document->id,
                    'pap_element_id' => $request->input('pap_element_id'),
                    'indicateur_id' => $request->input('indicateur_id'),
                    'periode_ref' => $request->input('periode_ref'),
                    'description' => $request->input('description'),
                    'lien_type' => $request->input('pap_element_id') ? DocumentLien::TYPE_PAP_ELEMENT : DocumentLien::TYPE_INDICATEUR,
                ]);
            }

            if ($lien) {
                $document->liens()->whereKeyNot($lien->id)->delete();
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }
            throw $e;
        }

        if ($newPath && $oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('documents.show', $document)
            ->with('status', 'Document mis a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document): RedirectResponse
    {
        if ($this->workflowService->isFrozen($document)) {
            return redirect()
                ->route('documents.show', $document)
                ->with('error', 'Suppression impossible: document valide ou verrouille.');
        }

        if ($document->chemin_stockage) {
            Storage::disk('local')->delete($document->chemin_stockage);
        }

        $document->delete();

        return redirect()
            ->route('documents.index')
            ->with('status', 'Document supprime.');
    }

    public function download(Document $document): StreamedResponse
    {
        $this->authorize('view', $document);

        if (!$document->chemin_stockage || !Storage::disk('local')->exists($document->chemin_stockage)) {
            abort(404);
        }

        return Storage::disk('local')->download($document->chemin_stockage, $document->nom);
    }

    public function submitWorkflow(Document $document): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $document,
            WorkflowState::SUBMITTED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('documents.show', $document)
            ->with($flashKey, $result['message']);
    }

    public function reviewWorkflow(Document $document): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $document,
            WorkflowState::IN_REVIEW,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('documents.show', $document)
            ->with($flashKey, $result['message']);
    }

    public function validateWorkflow(Document $document): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $document,
            WorkflowState::VALIDATED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('documents.show', $document)
            ->with($flashKey, $result['message']);
    }

    public function lockWorkflow(Document $document): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $document,
            WorkflowState::LOCKED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('documents.show', $document)
            ->with($flashKey, $result['message']);
    }

    public function requestRectification(Document $document): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $document,
            WorkflowState::RECTIFICATION_REQUESTED,
            request('commentaire'),
            request('justification')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('documents.show', $document)
            ->with($flashKey, $result['message']);
    }

    public function validateRectification(Document $document): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $document,
            WorkflowState::RECTIFIED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('documents.show', $document)
            ->with($flashKey, $result['message']);
    }
}
