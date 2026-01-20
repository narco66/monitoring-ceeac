<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\BudgetLigne;
use App\Models\ExecutionBudgetaire;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ExecutionBudgetairesSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
            $type = strtoupper(trim((string) ($row['type'] ?? '')));
            $periodeRef = trim((string) ($row['periode_ref'] ?? ''));
            $montant = $row['montant'] ?? null;
            $reference = trim((string) ($row['reference_piece'] ?? ''));

            if ($elementCode === '' || $type === '' || $montant === null) {
                $this->context->addError("Ligne {$line}: element/type/montant manquant.");
                continue;
            }

            if (!in_array($type, ['PREVISION', 'ENGAGEMENT', 'DECAISSEMENT'], true)) {
                $this->context->addError("Ligne {$line}: type execution invalide.");
                continue;
            }

            $element = $this->context->elementByCode($elementCode);
            if (!$element) {
                $this->context->addError("Ligne {$line}: element introuvable ({$elementCode}).");
                continue;
            }

            $budget = BudgetLigne::where('pap_element_id', $element->id)->first();
            if (!$budget) {
                $this->context->addError("Ligne {$line}: budget manquant pour l element.");
                continue;
            }

            $execution = ExecutionBudgetaire::updateOrCreate(
                [
                    'budget_ligne_id' => $budget->id,
                    'type' => $type,
                    'periode_ref' => $periodeRef !== '' ? $periodeRef : null,
                    'montant' => (float) $montant,
                ],
                [
                    'reference_piece' => $reference !== '' ? $reference : null,
                ]
            );

            if ($execution->wasRecentlyCreated) {
                $this->context->inc('executions');
            }
        }
    }
}
