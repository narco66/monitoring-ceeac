<?php

namespace App\Exports\Sheets;

use App\Models\DocumentLien;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class GedLiensSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return DocumentLien::query()
            ->with(['document', 'papElement', 'indicateur'])
            ->when($this->anneePapId, function ($q) {
                $q->whereHas('papElement', function ($q2) {
                    $q2->where('annee_pap_id', $this->anneePapId);
                });
            })
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'document_nom',
            'type_document',
            'document_hash',
            'lien_type',
            'pap_element_code',
            'indicateur_code',
            'periode_ref',
            'description',
        ];
    }

    public function title(): string
    {
        return 'GED_LIENS';
    }

    public function map($lien): array
    {
        return [
            $lien->document?->nom,
            $lien->document?->type_document,
            $lien->document?->hash,
            $lien->lien_type,
            $lien->papElement?->code,
            $lien->indicateur?->code,
            $lien->periode_ref,
            $lien->description,
        ];
    }
}
