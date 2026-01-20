<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\DependanceTache;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DependanceSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public function __construct(private ImportContext $context)
    {
    }

    public function collection(Collection $rows): void
    {
        if (!$this->context->anneePap) {
            return;
        }

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $sourceCode = strtoupper(trim((string) ($row['source_code'] ?? '')));
            $cibleCode = strtoupper(trim((string) ($row['cible_code'] ?? '')));
            $type = strtoupper(trim((string) ($row['type'] ?? 'FS')));

            if ($sourceCode === '' || $cibleCode === '') {
                $this->context->addError("Ligne {$line}: source/cible manquant.");
                continue;
            }

            if (!in_array($type, ['FS', 'SS', 'FF', 'SF'], true)) {
                $this->context->addError("Ligne {$line}: type dependance invalide.");
                continue;
            }

            $source = $this->context->elementByCode($sourceCode);
            $cible = $this->context->elementByCode($cibleCode);

            if (!$source || !$cible) {
                $this->context->addError("Ligne {$line}: tache source/cible introuvable.");
                continue;
            }

            if ($source->niveau !== 'TACHE' || $cible->niveau !== 'TACHE') {
                $this->context->addError("Ligne {$line}: dependance possible uniquement entre taches.");
                continue;
            }

            $dependance = DependanceTache::firstOrCreate([
                'source_tache_id' => $source->id,
                'cible_tache_id' => $cible->id,
                'type' => $type,
            ]);

            if ($dependance->wasRecentlyCreated) {
                $this->context->inc('dependances');
            }
        }
    }
}
