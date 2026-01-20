<?php

namespace App\Exports;

use App\Models\PapElement;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PapExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return PapElement::query()
            ->with(['parent', 'responsableStructure', 'budgets', 'indicateurs.valeurs', 'anneePap'])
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
            'responsable_structure_code',
            'budget_ceeac',
            'budget_partenaires',
            'budget_total',
            'indicateur_libelle',
            'indicateur_unite',
            'baseline_n_1',
            'cible_n',
            'source_verification',
        ];
    }

    public function map($element): array
    {
        $budget = $element->budgets->first();
        $indicateur = $element->indicateurs->first();
        $baseline = $indicateur?->valeurs->firstWhere('type_valeur', 'BASELINE_N_1');
        $cible = $indicateur?->valeurs->firstWhere('type_valeur', 'CIBLE_N');

        return [
            $element->anneePap?->annee,
            $element->code,
            $element->niveau,
            $element->parent?->code,
            $element->libelle,
            $element->responsableStructure?->code,
            $budget?->budget_ceeac,
            $budget?->budget_partenaires,
            $budget?->budget_total,
            $indicateur?->libelle,
            $indicateur?->unite,
            $baseline?->valeur,
            $cible?->valeur,
            $indicateur?->source_verification,
        ];
    }
}
