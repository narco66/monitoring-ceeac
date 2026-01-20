<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\BudgetLigne;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BudgetsSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public function __construct(private ImportContext $context)
    {
    }

    public function collection(Collection $rows): void
    {
        if (!$this->context->anneePap) {
            return;
        }

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $elementCode = strtoupper(trim((string) ($row['element_code'] ?? '')));
            $budgetCeeac = (float) ($row['budget_ceeac'] ?? 0);
            $budgetPartenaires = (float) ($row['budget_partenaires'] ?? 0);
            $budgetTotal = $row['budget_total'] ?? null;
            $devise = strtoupper(trim((string) ($row['devise'] ?? 'FCFA')));
            $annee = (int) ($row['annee'] ?? $this->context->anneePap->annee);
            $statut = strtoupper(trim((string) ($row['statut'] ?? 'BROUILLON')));

            if ($elementCode === '') {
                $this->context->addError("Ligne {$line}: element_code manquant.");
                continue;
            }

            $element = $this->context->elementByCode($elementCode);
            if (!$element) {
                $this->context->addError("Ligne {$line}: element introuvable ({$elementCode}).");
                continue;
            }

            $calcTotal = $budgetCeeac + $budgetPartenaires;
            if ($budgetTotal !== null && is_numeric($budgetTotal) && abs(((float) $budgetTotal) - $calcTotal) > 0.01) {
                $this->context->addError("Ligne {$line}: budget_total incoherent, recalcul applique.");
            }

            $budget = BudgetLigne::updateOrCreate(
                ['pap_element_id' => $element->id],
                [
                    'budget_ceeac' => $budgetCeeac,
                    'budget_partenaires' => $budgetPartenaires,
                    'budget_total' => $calcTotal,
                    'devise' => $devise ?: 'FCFA',
                    'annee' => $annee ?: $this->context->anneePap->annee,
                    'statut' => $statut ?: 'BROUILLON',
                ]
            );

            if ($budget->wasRecentlyCreated) {
                $this->context->inc('budgets');
            }
        }
    }
}
