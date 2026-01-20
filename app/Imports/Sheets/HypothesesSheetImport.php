<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\Hypothese;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class HypothesesSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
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
            $description = trim((string) ($row['description'] ?? ''));
            $categorie = strtoupper(trim((string) ($row['categorie'] ?? '')));
            $structureCode = strtoupper(trim((string) ($row['responsable_structure_code'] ?? '')));
            $responsableEmail = strtolower(trim((string) ($row['responsable_user_email'] ?? '')));
            $statut = strtoupper(trim((string) ($row['statut'] ?? 'BROUILLON')));

            if ($elementCode === '' || $libelle === '' || $structureCode === '') {
                $this->context->addError("Ligne {$line}: element/libelle/structure manquant.");
                continue;
            }

            $element = $this->context->elementByCode($elementCode);
            if (!$element) {
                $this->context->addError("Ligne {$line}: element introuvable ({$elementCode}).");
                continue;
            }

            $structure = Structure::where('code', $structureCode)->first();
            if (!$structure) {
                $this->context->addError("Ligne {$line}: structure introuvable.");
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

            $hypothese = Hypothese::updateOrCreate(
                ['pap_element_id' => $element->id, 'libelle' => $libelle],
                [
                    'description' => $description !== '' ? $description : null,
                    'categorie' => $categorie !== '' ? $categorie : null,
                    'responsable_structure_id' => $structure->id,
                    'responsable_user_id' => $responsableUserId,
                    'statut' => $statut ?: 'BROUILLON',
                ]
            );

            if ($hypothese->wasRecentlyCreated) {
                $this->context->inc('hypotheses');
            }
        }
    }
}
