<?php

namespace App\Imports;

use App\Imports\Sheets\BudgetsSheetImport;
use App\Imports\Sheets\DependanceSheetImport;
use App\Imports\Sheets\ExecutionBudgetairesSheetImport;
use App\Imports\Sheets\GedLiensSheetImport;
use App\Imports\Sheets\IndicateursSheetImport;
use App\Imports\Sheets\IndicateurValeursSheetImport;
use App\Imports\Sheets\MitigationsSheetImport;
use App\Imports\Sheets\HypothesesSheetImport;
use App\Imports\Sheets\PapElementsSheetImport;
use App\Imports\Sheets\PlanningsSheetImport;
use App\Imports\Sheets\RisquesSheetImport;
use Maatwebsite\Excel\Concerns\SkipsUnknownSheets;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PapWorkbookImport implements WithMultipleSheets, SkipsUnknownSheets
{
    private ImportContext $context;

    public function __construct(int $anneePapId)
    {
        $this->context = new ImportContext($anneePapId);
    }

    public function sheets(): array
    {
        return [
            'PAP' => new PapElementsSheetImport($this->context),
            'INDICATEURS' => new IndicateursSheetImport($this->context),
            'INDICATEUR_VALEURS' => new IndicateurValeursSheetImport($this->context),
            'BUDGETS' => new BudgetsSheetImport($this->context),
            'EXECUTIONS' => new ExecutionBudgetairesSheetImport($this->context),
            'RISQUES' => new RisquesSheetImport($this->context),
            'MITIGATIONS' => new MitigationsSheetImport($this->context),
            'HYPOTHESES' => new HypothesesSheetImport($this->context),
            'PLANNINGS' => new PlanningsSheetImport($this->context),
            'DEPENDANCES' => new DependanceSheetImport($this->context),
            'GED_LIENS' => new GedLiensSheetImport($this->context),
        ];
    }

    public function summary(): array
    {
        return [
            'elements' => $this->context->counts['elements'],
            'indicateurs' => $this->context->counts['indicateurs'],
            'indicateur_valeurs' => $this->context->counts['indicateur_valeurs'],
            'budgets' => $this->context->counts['budgets'],
            'executions' => $this->context->counts['executions'],
            'risques' => $this->context->counts['risques'],
            'mitigations' => $this->context->counts['mitigations'],
            'hypotheses' => $this->context->counts['hypotheses'] ?? 0,
            'plannings' => $this->context->counts['plannings'],
            'dependances' => $this->context->counts['dependances'],
            'ged_ignored' => $this->context->counts['ged_ignored'],
            'errors' => $this->context->errors,
        ];
    }

    public function onUnknownSheet($sheetName): void
    {
        $this->context->addError("Onglet inconnu ignore: {$sheetName}.");
    }
}
