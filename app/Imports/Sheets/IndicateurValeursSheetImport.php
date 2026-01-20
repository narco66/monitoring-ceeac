<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\IndicateurValeur;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class IndicateurValeursSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
            $indicateurCode = strtoupper(trim((string) ($row['indicateur_code'] ?? '')));
            $indicateurLibelle = trim((string) ($row['indicateur_libelle'] ?? ''));
            $typeValeur = strtoupper(trim((string) ($row['type_valeur'] ?? '')));
            $periodeType = strtoupper(trim((string) ($row['periode_type'] ?? '')));
            $periodeRef = trim((string) ($row['periode_ref'] ?? ''));
            $valeur = trim((string) ($row['valeur'] ?? ''));
            $valeurNumerique = $row['valeur_numerique'] ?? null;
            $commentaire = trim((string) ($row['commentaire'] ?? ''));
            $statut = strtoupper(trim((string) ($row['statut_validation'] ?? 'BROUILLON')));

            if ($elementCode === '' || $indicateurLibelle === '' || $typeValeur === '' || $valeur === '') {
                $this->context->addError("Ligne {$line}: element/indicateur/type/valeur manquant.");
                continue;
            }

            $indicateur = $this->context->indicateurByKey(
                $indicateurCode !== '' ? $indicateurCode : null,
                $elementCode,
                $indicateurLibelle
            );

            if (!$indicateur) {
                $this->context->addError("Ligne {$line}: indicateur introuvable ({$indicateurLibelle}).");
                continue;
            }

            if (!in_array($typeValeur, ['BASELINE_N_1', 'CIBLE_N', 'REALISATION'], true)) {
                $this->context->addError("Ligne {$line}: type_valeur invalide.");
                continue;
            }

            if ($typeValeur === 'REALISATION') {
                $hasBaseline = IndicateurValeur::query()
                    ->where('indicateur_id', $indicateur->id)
                    ->where('type_valeur', 'BASELINE_N_1')
                    ->exists();
                if (!$hasBaseline) {
                    $this->context->addError("Ligne {$line}: baseline N-1 manquante pour realisation.");
                }
            }

            $record = IndicateurValeur::updateOrCreate(
                [
                    'indicateur_id' => $indicateur->id,
                    'type_valeur' => $typeValeur,
                    'periode_ref' => $periodeRef !== '' ? $periodeRef : null,
                ],
                [
                    'periode_type' => $periodeType !== '' ? $periodeType : null,
                    'valeur' => $valeur,
                    'valeur_numerique' => is_numeric($valeurNumerique) ? $valeurNumerique : null,
                    'commentaire' => $commentaire !== '' ? $commentaire : null,
                    'statut_validation' => $statut ?: 'BROUILLON',
                ]
            );

            if ($record->wasRecentlyCreated) {
                $this->context->inc('indicateur_valeurs');
            }
        }
    }
}
