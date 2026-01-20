<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\Planning;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PlanningsSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
            $dateDebut = $row['date_debut'] ?? null;
            $dateFin = $row['date_fin'] ?? null;
            $periodeType = strtoupper(trim((string) ($row['periode_type'] ?? '')));
            $periodeRef = trim((string) ($row['periode_ref'] ?? ''));
            $duree = $row['duree'] ?? null;
            $jalon = $row['jalon'] ?? null;
            $progression = $row['progression'] ?? 0;
            $statutExecution = strtoupper(trim((string) ($row['statut_execution'] ?? 'NON_DEMARREE')));

            if ($elementCode === '' || !$dateDebut || !$dateFin) {
                $this->context->addError("Ligne {$line}: element/date_debut/date_fin manquant.");
                continue;
            }

            $element = $this->context->elementByCode($elementCode);
            if (!$element) {
                $this->context->addError("Ligne {$line}: element introuvable ({$elementCode}).");
                continue;
            }

            if (!in_array($element->niveau, ['A', 'TACHE'], true)) {
                $this->context->addError("Ligne {$line}: planning autorise uniquement pour A/TACHE.");
                continue;
            }

            $planning = Planning::updateOrCreate(
                ['pap_element_id' => $element->id],
                [
                    'date_debut' => $dateDebut,
                    'date_fin' => $dateFin,
                    'periode_type' => $periodeType !== '' ? $periodeType : null,
                    'periode_ref' => $periodeRef !== '' ? $periodeRef : null,
                    'duree' => $duree !== null ? (int) $duree : null,
                    'jalon' => filter_var($jalon, FILTER_VALIDATE_BOOLEAN),
                    'progression' => (int) $progression,
                    'statut_execution' => $statutExecution ?: 'NON_DEMARREE',
                ]
            );

            if ($planning->wasRecentlyCreated) {
                $this->context->inc('plannings');
            }
        }
    }
}
