<?php

namespace App\Exports;

use App\Exports\Sheets\BudgetsSheet;
use App\Exports\Sheets\DependancesSheet;
use App\Exports\Sheets\ExecutionBudgetairesSheet;
use App\Exports\Sheets\GedLiensSheet;
use App\Exports\Sheets\IndicateursSheet;
use App\Exports\Sheets\IndicateurValeursSheet;
use App\Exports\Sheets\MitigationsSheet;
use App\Exports\Sheets\HypothesesSheet;
use App\Exports\Sheets\PapElementsSheet;
use App\Exports\Sheets\PlanningsSheet;
use App\Exports\Sheets\RisquesSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PapWorkbookExport implements WithMultipleSheets
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function sheets(): array
    {
        return [
            'PAP' => new PapElementsSheet($this->anneePapId),
            'INDICATEURS' => new IndicateursSheet($this->anneePapId),
            'INDICATEUR_VALEURS' => new IndicateurValeursSheet($this->anneePapId),
            'BUDGETS' => new BudgetsSheet($this->anneePapId),
            'EXECUTIONS' => new ExecutionBudgetairesSheet($this->anneePapId),
            'RISQUES' => new RisquesSheet($this->anneePapId),
            'MITIGATIONS' => new MitigationsSheet($this->anneePapId),
            'HYPOTHESES' => new HypothesesSheet($this->anneePapId),
            'PLANNINGS' => new PlanningsSheet($this->anneePapId),
            'DEPENDANCES' => new DependancesSheet($this->anneePapId),
            'GED_LIENS' => new GedLiensSheet($this->anneePapId),
        ];
    }
}
