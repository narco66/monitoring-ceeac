<?php

namespace App\Exports\Sheets;

use App\Models\Planning;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class PlanningsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return Planning::query()
            ->with('papElement')
            ->whereHas('papElement', function ($q) {
                if ($this->anneePapId) {
                    $q->where('annee_pap_id', $this->anneePapId);
                }
            })
            ->orderBy('date_debut')
            ->get();
    }

    public function headings(): array
    {
        return [
            'element_code',
            'date_debut',
            'date_fin',
            'periode_type',
            'periode_ref',
            'duree',
            'jalon',
            'progression',
            'statut_execution',
        ];
    }

    public function title(): string
    {
        return 'PLANNINGS';
    }

    public function map($planning): array
    {
        return [
            $planning->papElement?->code,
            optional($planning->date_debut)->format('Y-m-d'),
            optional($planning->date_fin)->format('Y-m-d'),
            $planning->periode_type,
            $planning->periode_ref,
            $planning->duree,
            $planning->jalon ? '1' : '0',
            $planning->progression,
            $planning->statut_execution,
        ];
    }
}
