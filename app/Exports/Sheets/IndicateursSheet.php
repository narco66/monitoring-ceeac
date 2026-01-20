<?php

namespace App\Exports\Sheets;

use App\Models\Indicateur;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class IndicateursSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return Indicateur::query()
            ->with(['papElement', 'responsableStructure', 'responsableUser'])
            ->whereHas('papElement', function ($q) {
                if ($this->anneePapId) {
                    $q->where('annee_pap_id', $this->anneePapId);
                }
            })
            ->orderBy('libelle')
            ->get();
    }

    public function headings(): array
    {
        return [
            'element_code',
            'indicateur_code',
            'indicateur_libelle',
            'unite',
            'formule',
            'periodicite',
            'source_verification',
            'responsable_structure_code',
            'responsable_user_email',
            'statut',
        ];
    }

    public function title(): string
    {
        return 'INDICATEURS';
    }

    public function map($indicateur): array
    {
        return [
            $indicateur->papElement?->code,
            $indicateur->code,
            $indicateur->libelle,
            $indicateur->unite,
            $indicateur->formule,
            $indicateur->periodicite,
            $indicateur->source_verification,
            $indicateur->responsableStructure?->code,
            $indicateur->responsableUser?->email,
            $indicateur->statut,
        ];
    }
}
