<?php

namespace App\Http\Controllers;

use App\Exports\PapWorkbookExport;
use App\Exports\PapTemplateExport;
use App\Http\Requests\StorePapImportRequest;
use App\Imports\PapWorkbookImport;
use App\Models\AnneePap;
use App\Models\PapElement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ImportExportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:reports.view')->only(['index', 'template']);
        $this->middleware('can:reports.export')->only(['exportPap', 'exportPapPdf', 'importPap']);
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

        return view('import_export.index', compact('annees'));
    }

    public function template(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(new PapTemplateExport(), 'pap_template.xlsx');
    }

    public function exportPap(Request $request): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $request->validate([
            'annee_pap_id' => ['nullable', 'exists:annee_paps,id'],
        ]);

        $anneePapId = $request->input('annee_pap_id');
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            abort(403);
        }

        return Excel::download(new PapWorkbookExport($anneePapId), 'pap_export.xlsx');
    }

    public function importPap(StorePapImportRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            abort(403);
        }

        $anneePapId = (int) $request->input('annee_pap_id');
        $import = new PapWorkbookImport($anneePapId);

        Excel::import($import, $request->file('fichier'));

        $summary = $import->summary();

        return redirect()
            ->route('import-export.index')
            ->with('import_summary', $summary);
    }

    public function exportPapPdf(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $request->validate([
            'annee_pap_id' => ['nullable', 'exists:annee_paps,id'],
        ]);

        $anneePapId = $request->input('annee_pap_id');
        $user = $request->user();
        $structureId = $user && !$user->hasGlobalAccess() ? $user->structure_id : null;
        $elements = PapElement::query()
            ->with('parent', 'responsableStructure', 'anneePap')
            ->when($anneePapId, function ($q) use ($anneePapId) {
                $q->where('annee_pap_id', $anneePapId);
            })
            ->when($structureId, function ($q) use ($structureId) {
                $q->where('responsable_structure_id', $structureId);
            })
            ->orderBy('code')
            ->get();

        $pdf = Pdf::loadView('exports.pap_pdf', [
            'elements' => $elements,
        ]);

        return $pdf->download('pap_export.pdf');
    }
}
