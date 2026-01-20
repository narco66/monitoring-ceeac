<?php

namespace App\Exports\Sheets;

use App\Models\DependanceTache;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class DependancesSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function __construct(private ?int $anneePapId = null)
    {
    }

    public function collection(): Collection
    {
        return DependanceTache::query()
            ->with(['sourceTache', 'cibleTache'])
            ->whereHas('sourceTache', function ($q) {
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
            'source_code',
            'cible_code',
            'type',
        ];
    }

    public function title(): string
    {
        return 'DEPENDANCES';
    }

    public function map($dependance): array
    {
        return [
            $dependance->sourceTache?->code,
            $dependance->cibleTache?->code,
            $dependance->type,
        ];
    }
}
