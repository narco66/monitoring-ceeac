<?php

namespace App\Exports\Sheets;

use App\Models\Mitigation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class MitigationsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return Mitigation::query()
            ->with(['risque.papElement', 'responsableStructure'])
            ->whereHas('risque.papElement', function ($q) {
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
            'risque_libelle',
            'mesure',
            'responsable_structure_code',
            'date_echeance',
            'etat',
        ];
    }

    public function title(): string
    {
        return 'MITIGATIONS';
    }

    public function map($mitigation): array
    {
        return [
            $mitigation->risque?->papElement?->code,
            $mitigation->risque?->libelle,
            $mitigation->mesure,
            $mitigation->responsableStructure?->code,
            optional($mitigation->date_echeance)->format('Y-m-d'),
            $mitigation->etat,
        ];
    }
}
