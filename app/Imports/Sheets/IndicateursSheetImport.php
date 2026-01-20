<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\Indicateur;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class IndicateursSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private const ALLOWED_LEVELS = ['OG', 'OD', 'AXE', 'P', 'SP', 'A'];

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
            $code = strtoupper(trim((string) ($row['indicateur_code'] ?? '')));
            $libelle = trim((string) ($row['indicateur_libelle'] ?? ''));
            $unite = trim((string) ($row['unite'] ?? ''));
            $formule = trim((string) ($row['formule'] ?? ''));
            $periodicite = strtoupper(trim((string) ($row['periodicite'] ?? '')));
            $source = trim((string) ($row['source_verification'] ?? ''));
            $structureCode = strtoupper(trim((string) ($row['responsable_structure_code'] ?? '')));
            $responsableEmail = strtolower(trim((string) ($row['responsable_user_email'] ?? '')));
            $statut = strtoupper(trim((string) ($row['statut'] ?? 'BROUILLON')));

            if ($elementCode === '' || $libelle === '' || $unite === '' || $periodicite === '' || $source === '' || $structureCode === '') {
                $this->context->addError("Ligne {$line}: element/indicateur/unite/periodicite/source/structure manquant.");
                continue;
            }

            $element = $this->context->elementByCode($elementCode);
            if (!$element) {
                $this->context->addError("Ligne {$line}: element introuvable ({$elementCode}).");
                continue;
            }

            if (!in_array($element->niveau, self::ALLOWED_LEVELS, true)) {
                $this->context->addError("Ligne {$line}: niveau {$element->niveau} non eligible aux indicateurs.");
                continue;
            }

            $structure = Structure::where('code', $structureCode)->first();
            if (!$structure) {
                $this->context->addError("Ligne {$line}: structure indicateur introuvable.");
                continue;
            }

            $responsableUserId = null;
            if ($responsableEmail !== '') {
                $user = User::where('email', $responsableEmail)->first();
                if (!$user) {
                    $this->context->addError("Ligne {$line}: responsable_user_email introuvable.");
                    continue;
                }
                $responsableUserId = $user->id;
            }

            $key = $this->context->indicateurKey($code ?: null, $elementCode, $libelle);

            $indicateur = Indicateur::updateOrCreate(
                $code !== ''
                    ? ['pap_element_id' => $element->id, 'code' => $code]
                    : ['pap_element_id' => $element->id, 'libelle' => $libelle],
                [
                    'code' => $code !== '' ? $code : null,
                    'libelle' => $libelle,
                    'unite' => $unite,
                    'formule' => $formule !== '' ? $formule : null,
                    'periodicite' => $periodicite,
                    'source_verification' => $source,
                    'responsable_structure_id' => $structure->id,
                    'responsable_user_id' => $responsableUserId,
                    'statut' => $statut ?: 'BROUILLON',
                ]
            );

            if ($indicateur->wasRecentlyCreated) {
                $this->context->inc('indicateurs');
            }

            $this->context->indicateursByKey[$key] = $indicateur;
        }
    }
}
