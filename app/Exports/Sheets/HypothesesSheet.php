<?php

namespace App\Exports\Sheets;

use App\Models\Hypothese;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class HypothesesSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return Hypothese::query()
            ->with(['papElement', 'responsableStructure', 'responsableUser'])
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
            'description',
            'categorie',
            'responsable_structure_code',
            'responsable_user_email',
            'statut',
        ];
    }

    public function title(): string
    {
        return 'HYPOTHESES';
    }

    public function map($hypothese): array
    {
        return [
            $hypothese->papElement?->code,
            $hypothese->libelle,
            $hypothese->description,
            $hypothese->categorie,
            $hypothese->responsableStructure?->code,
            $hypothese->responsableUser?->email,
            $hypothese->statut,
        ];
    }
}
