<?php

namespace App\Exports\Sheets;

use App\Models\BudgetLigne;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class BudgetsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return BudgetLigne::query()
            ->with('papElement')
            ->whereHas('papElement', function ($q) {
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
            'budget_ceeac',
            'budget_partenaires',
            'budget_total',
            'devise',
            'annee',
            'statut',
        ];
    }

    public function title(): string
    {
        return 'BUDGETS';
    }

    public function map($budget): array
    {
        return [
            $budget->papElement?->code,
            $budget->budget_ceeac,
            $budget->budget_partenaires,
            $budget->budget_total,
            $budget->devise,
            $budget->annee,
            $budget->statut,
        ];
    }
}
