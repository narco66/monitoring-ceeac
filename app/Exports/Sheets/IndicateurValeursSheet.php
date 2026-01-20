<?php

namespace App\Exports\Sheets;

use App\Models\IndicateurValeur;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class IndicateurValeursSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return IndicateurValeur::query()
            ->with('indicateur.papElement')
            ->whereHas('indicateur.papElement', function ($q) {
                if ($this->anneePapId) {
                    $q->where('annee_pap_id', $this->anneePapId);
                }
            })
            ->orderBy('indicateur_id')
            ->orderBy('type_valeur')
            ->orderBy('periode_ref')
            ->get();
    }

    public function headings(): array
    {
        return [
            'element_code',
            'indicateur_code',
            'indicateur_libelle',
            'type_valeur',
            'periode_type',
            'periode_ref',
            'valeur',
            'valeur_numerique',
            'commentaire',
            'statut_validation',
        ];
    }

    public function title(): string
    {
        return 'INDICATEUR_VALEURS';
    }

    public function map($valeur): array
    {
        return [
            $valeur->indicateur?->papElement?->code,
            $valeur->indicateur?->code,
            $valeur->indicateur?->libelle,
            $valeur->type_valeur,
            $valeur->periode_type,
            $valeur->periode_ref,
            $valeur->valeur,
            $valeur->valeur_numerique,
            $valeur->commentaire,
            $valeur->statut_validation,
        ];
    }
}
