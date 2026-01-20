<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\Risque;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class RisquesSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
            $libelle = trim((string) ($row['libelle'] ?? ''));
            $categorie = strtoupper(trim((string) ($row['categorie'] ?? '')));
            $probabilite = strtoupper(trim((string) ($row['probabilite'] ?? '')));
            $impact = strtoupper(trim((string) ($row['impact'] ?? '')));
            $criticite = strtoupper(trim((string) ($row['criticite'] ?? '')));
            $etat = strtoupper(trim((string) ($row['etat'] ?? 'OUVERT')));

            if ($elementCode === '' || $libelle === '' || $categorie === '' || $probabilite === '' || $impact === '') {
                $this->context->addError("Ligne {$line}: element/libelle/categorie/probabilite/impact manquant.");
                continue;
            }

            $element = $this->context->elementByCode($elementCode);
            if (!$element) {
                $this->context->addError("Ligne {$line}: element introuvable ({$elementCode}).");
                continue;
            }

            $risque = Risque::updateOrCreate(
                ['pap_element_id' => $element->id, 'libelle' => $libelle],
                [
                    'categorie' => $categorie,
                    'probabilite' => $probabilite,
                    'impact' => $impact,
                    'criticite' => $criticite !== '' ? $criticite : null,
                    'etat' => $etat ?: 'OUVERT',
                ]
            );

            if ($risque->wasRecentlyCreated) {
                $this->context->inc('risques');
            }

            $key = $this->context->risqueKey($elementCode, $libelle);
            $this->context->risquesByKey[$key] = $risque;
        }
    }
}
