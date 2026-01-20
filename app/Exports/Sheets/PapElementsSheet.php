<?php

namespace App\Exports\Sheets;

use App\Models\PapElement;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class PapElementsSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return PapElement::query()
            ->with(['parent', 'responsableStructure', 'responsableUser', 'anneePap'])
            ->when($this->anneePapId, function ($q) {
                $q->where('annee_pap_id', $this->anneePapId);
            })
            ->orderBy('code')
            ->get();
    }

    public function headings(): array
    {
        return [
            'annee',
            'code',
            'niveau',
            'parent_code',
            'libelle',
            'description',
            'responsable_structure_code',
            'responsable_user_email',
            'statut',
            'ordre',
            'date_debut_prevue',
            'date_fin_prevue',
        ];
    }

    public function title(): string
    {
        return 'PAP';
    }

    public function map($element): array
    {
        return [
            $element->anneePap?->annee,
            $element->code,
            $element->niveau,
            $element->parent?->code,
            $element->libelle,
            $element->description,
            $element->responsableStructure?->code,
            $element->responsableUser?->email,
            $element->statut,
            $element->ordre,
            optional($element->date_debut_prevue)->format('Y-m-d'),
            optional($element->date_fin_prevue)->format('Y-m-d'),
        ];
    }
}
