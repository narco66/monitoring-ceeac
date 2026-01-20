<?php

namespace App\Exports\Sheets;

use App\Models\ExecutionBudgetaire;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class ExecutionBudgetairesSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return ExecutionBudgetaire::query()
            ->with('budgetLigne.papElement')
            ->whereHas('budgetLigne.papElement', function ($q) {
                if ($this->anneePapId) {
                    $q->where('annee_pap_id', $this->anneePapId);
                }
            })
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'element_code',
            'type',
            'periode_ref',
            'montant',
            'reference_piece',
        ];
    }

    public function title(): string
    {
        return 'EXECUTIONS';
    }

    public function map($execution): array
    {
        return [
            $execution->budgetLigne?->papElement?->code,
            $execution->type,
            $execution->periode_ref,
            $execution->montant,
            $execution->reference_piece,
        ];
    }
}
