<?php

namespace App\Exports\Sheets;

use App\Models\Risque;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class RisquesSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return Risque::query()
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
            'libelle',
            'categorie',
            'probabilite',
            'impact',
            'criticite',
            'etat',
        ];
    }

    public function title(): string
    {
        return 'RISQUES';
    }

    public function map($risque): array
    {
        return [
            $risque->papElement?->code,
            $risque->libelle,
            $risque->categorie,
            $risque->probabilite,
            $risque->impact,
            $risque->criticite,
            $risque->etat,
        ];
    }
}
