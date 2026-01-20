<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnneePapController;
use App\Http\Controllers\StructureController;
use App\Http\Controllers\PapElementController;
use App\Http\Controllers\IndicateurController;
use App\Http\Controllers\IndicateurValeurController;
use App\Http\Controllers\BudgetLigneController;
use App\Http\Controllers\ExecutionBudgetaireController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\DependanceTacheController;
use App\Http\Controllers\RisqueController;
use App\Http\Controllers\HypotheseController;
use App\Http\Controllers\MitigationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\UserAdminController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('annee-paps', AnneePapController::class)
        ->parameters(['annee-paps' => 'anneePap']);
    Route::patch('annee-paps/{anneePap}/cloturer', [AnneePapController::class, 'cloturer'])
        ->name('annee-paps.cloturer');
    Route::patch('annee-paps/{anneePap}/archiver', [AnneePapController::class, 'archiver'])
        ->name('annee-paps.archiver');

    Route::resource('structures', StructureController::class);
    Route::resource('pap-elements', PapElementController::class)
        ->parameters(['pap-elements' => 'papElement']);
    Route::patch('pap-elements/{papElement}/submit', [PapElementController::class, 'submitWorkflow'])
        ->name('pap-elements.submit');
    Route::patch('pap-elements/{papElement}/review', [PapElementController::class, 'reviewWorkflow'])
        ->name('pap-elements.review');
    Route::patch('pap-elements/{papElement}/validate', [PapElementController::class, 'validateWorkflow'])
        ->name('pap-elements.validate');
    Route::patch('pap-elements/{papElement}/lock', [PapElementController::class, 'lockWorkflow'])
        ->name('pap-elements.lock');
    Route::patch('pap-elements/{papElement}/rectify', [PapElementController::class, 'requestRectification'])
        ->name('pap-elements.rectify');
    Route::patch('pap-elements/{papElement}/rectify/validate', [PapElementController::class, 'validateRectification'])
        ->name('pap-elements.rectify.validate');

    Route::resource('indicateurs', IndicateurController::class)
        ->parameters(['indicateurs' => 'indicateur']);
    Route::post('indicateurs/{indicateur}/valeurs', [IndicateurValeurController::class, 'store'])
        ->name('indicateurs.valeurs.store');
    Route::delete('indicateurs/{indicateur}/valeurs/{indicateurValeur}', [IndicateurValeurController::class, 'destroy'])
        ->name('indicateurs.valeurs.destroy');
    Route::patch('indicateurs/{indicateur}/valeurs/{indicateurValeur}/validate', [IndicateurValeurController::class, 'validateWorkflow'])
        ->name('indicateurs.valeurs.validate');
    Route::patch('indicateurs/{indicateur}/valeurs/{indicateurValeur}/lock', [IndicateurValeurController::class, 'lockWorkflow'])
        ->name('indicateurs.valeurs.lock');
    Route::patch('indicateurs/{indicateur}/valeurs/{indicateurValeur}/submit', [IndicateurValeurController::class, 'submitWorkflow'])
        ->name('indicateurs.valeurs.submit');
    Route::patch('indicateurs/{indicateur}/valeurs/{indicateurValeur}/review', [IndicateurValeurController::class, 'reviewWorkflow'])
        ->name('indicateurs.valeurs.review');
    Route::patch('indicateurs/{indicateur}/valeurs/{indicateurValeur}/rectify', [IndicateurValeurController::class, 'requestRectification'])
        ->name('indicateurs.valeurs.rectify');
    Route::patch('indicateurs/{indicateur}/valeurs/{indicateurValeur}/rectify/validate', [IndicateurValeurController::class, 'validateRectification'])
        ->name('indicateurs.valeurs.rectify.validate');
    Route::patch('indicateurs/{indicateur}/validate', [IndicateurController::class, 'validateWorkflow'])
        ->name('indicateurs.validate');
    Route::patch('indicateurs/{indicateur}/lock', [IndicateurController::class, 'lockWorkflow'])
        ->name('indicateurs.lock');
    Route::patch('indicateurs/{indicateur}/submit', [IndicateurController::class, 'submitWorkflow'])
        ->name('indicateurs.submit');
    Route::patch('indicateurs/{indicateur}/review', [IndicateurController::class, 'reviewWorkflow'])
        ->name('indicateurs.review');
    Route::patch('indicateurs/{indicateur}/rectify', [IndicateurController::class, 'requestRectification'])
        ->name('indicateurs.rectify');
    Route::patch('indicateurs/{indicateur}/rectify/validate', [IndicateurController::class, 'validateRectification'])
        ->name('indicateurs.rectify.validate');

    Route::resource('budgets', BudgetLigneController::class)
        ->parameters(['budgets' => 'budgetLigne']);
    Route::post('budgets/{budgetLigne}/executions', [ExecutionBudgetaireController::class, 'store'])
        ->name('budgets.executions.store');
    Route::delete('budgets/{budgetLigne}/executions/{executionBudgetaire}', [ExecutionBudgetaireController::class, 'destroy'])
        ->name('budgets.executions.destroy');
    Route::patch('budgets/{budgetLigne}/validate', [BudgetLigneController::class, 'validateWorkflow'])
        ->name('budgets.validate');
    Route::patch('budgets/{budgetLigne}/lock', [BudgetLigneController::class, 'lockWorkflow'])
        ->name('budgets.lock');
    Route::patch('budgets/{budgetLigne}/submit', [BudgetLigneController::class, 'submitWorkflow'])
        ->name('budgets.submit');
    Route::patch('budgets/{budgetLigne}/review', [BudgetLigneController::class, 'reviewWorkflow'])
        ->name('budgets.review');
    Route::patch('budgets/{budgetLigne}/rectify', [BudgetLigneController::class, 'requestRectification'])
        ->name('budgets.rectify');
    Route::patch('budgets/{budgetLigne}/rectify/validate', [BudgetLigneController::class, 'validateRectification'])
        ->name('budgets.rectify.validate');

    Route::resource('planning', PlanningController::class)
        ->parameters(['planning' => 'planning']);
    Route::post('dependances', [DependanceTacheController::class, 'store'])
        ->name('dependances.store');
    Route::delete('dependances/{dependanceTache}', [DependanceTacheController::class, 'destroy'])
        ->name('dependances.destroy');

    Route::resource('risques', RisqueController::class)
        ->parameters(['risques' => 'risque']);
    Route::resource('hypotheses', HypotheseController::class)
        ->parameters(['hypotheses' => 'hypothese']);
    Route::post('risques/{risque}/mitigations', [MitigationController::class, 'store'])
        ->name('risques.mitigations.store');
    Route::delete('risques/{risque}/mitigations/{mitigation}', [MitigationController::class, 'destroy'])
        ->name('risques.mitigations.destroy');

    Route::resource('documents', DocumentController::class)
        ->parameters(['documents' => 'document']);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');
    Route::patch('documents/{document}/validate', [DocumentController::class, 'validateWorkflow'])
        ->name('documents.validate');
    Route::patch('documents/{document}/lock', [DocumentController::class, 'lockWorkflow'])
        ->name('documents.lock');
    Route::patch('documents/{document}/submit', [DocumentController::class, 'submitWorkflow'])
        ->name('documents.submit');
    Route::patch('documents/{document}/review', [DocumentController::class, 'reviewWorkflow'])
        ->name('documents.review');
    Route::patch('documents/{document}/rectify', [DocumentController::class, 'requestRectification'])
        ->name('documents.rectify');
    Route::patch('documents/{document}/rectify/validate', [DocumentController::class, 'validateRectification'])
        ->name('documents.rectify.validate');

    Route::get('import-export', [ImportExportController::class, 'index'])
        ->name('import-export.index');
    Route::get('import-export/template', [ImportExportController::class, 'template'])
        ->name('import-export.template');
    Route::post('import-export/import', [ImportExportController::class, 'importPap'])
        ->name('import-export.import');
    Route::get('import-export/export', [ImportExportController::class, 'exportPap'])
        ->name('import-export.export');
    Route::get('import-export/export-pdf', [ImportExportController::class, 'exportPapPdf'])
        ->name('import-export.export-pdf');

    Route::get('reports', [ReportingController::class, 'index'])
        ->name('reports.index');
    Route::get('reports/rapport', [ReportingController::class, 'rapport'])
        ->name('reports.rapport');
    Route::get('reports/rapport/pdf', [ReportingController::class, 'rapportPdf'])
        ->name('reports.rapport.pdf');

    Route::get('audit', [AuditController::class, 'index'])
        ->name('audit.index');

    Route::get('admin/utilisateurs', [UserAdminController::class, 'index'])
        ->name('admin.users.index');
    Route::get('admin/roles', [RolePermissionController::class, 'index'])
        ->name('admin.roles.index');
    Route::patch('admin/roles/{role}', [RolePermissionController::class, 'update'])
        ->name('admin.roles.update');
    Route::get('admin/parametres', [SettingsController::class, 'index'])
        ->name('admin.settings.index');

    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markRead'])
        ->name('notifications.read');
    Route::patch('notifications/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.read-all');
    Route::get('notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::get('notifications/export', [NotificationController::class, 'export'])
        ->name('notifications.export');
});

require __DIR__.'/auth.php';
