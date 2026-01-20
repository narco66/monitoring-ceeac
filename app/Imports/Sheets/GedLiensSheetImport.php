<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GedLiensSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
            $lienType = strtoupper(trim((string) ($row['lien_type'] ?? '')));
            if ($lienType && !in_array($lienType, ['PAP_ELEMENT', 'INDICATEUR'], true)) {
                $this->context->addError("Ligne {$line}: type de lien GED invalide.");
            }
            $this->context->inc('ged_ignored');
            $this->context->addError("Ligne {$line}: GED non importee (fichiers non inclus).");
        }
    }
}
