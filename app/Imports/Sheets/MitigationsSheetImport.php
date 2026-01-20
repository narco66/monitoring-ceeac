<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\Mitigation;
use App\Models\Structure;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MitigationsSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
            $elementCode = strtoupper(trim((string) ($row['element_code'] ?? '')));
            $risqueLibelle = trim((string) ($row['risque_libelle'] ?? ''));
            $mesure = trim((string) ($row['mesure'] ?? ''));
            $structureCode = strtoupper(trim((string) ($row['responsable_structure_code'] ?? '')));
            $dateEcheance = $row['date_echeance'] ?? null;
            $etat = strtoupper(trim((string) ($row['etat'] ?? 'PLANIFIEE')));

            if ($elementCode === '' || $risqueLibelle === '' || $mesure === '' || $structureCode === '') {
                $this->context->addError("Ligne {$line}: element/risque/mesure/structure manquant.");
                continue;
            }

            $risque = $this->context->risqueByKey($elementCode, $risqueLibelle);
            if (!$risque) {
                $this->context->addError("Ligne {$line}: risque introuvable ({$risqueLibelle}).");
                continue;
            }

            $structure = Structure::where('code', $structureCode)->first();
            if (!$structure) {
                $this->context->addError("Ligne {$line}: structure mitigation introuvable.");
                continue;
            }

            $mitigation = Mitigation::updateOrCreate(
                ['risque_id' => $risque->id, 'mesure' => $mesure],
                [
                    'responsable_structure_id' => $structure->id,
                    'date_echeance' => $dateEcheance ?: null,
                    'etat' => $etat ?: 'PLANIFIEE',
                ]
            );

            if ($mitigation->wasRecentlyCreated) {
                $this->context->inc('mitigations');
            }
        }
    }
}
