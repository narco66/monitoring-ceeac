<?php

namespace App\Imports\Sheets;

use App\Imports\ImportContext;
use App\Models\PapElement;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PapElementsSheetImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private const PARENT_MAP = [
        'OD' => 'OG',
        'AXE' => 'OD',
        'P' => 'AXE',
        'SP' => 'P',
        'A' => 'SP',
        'TACHE' => 'A',
    ];

    public function __construct(private ImportContext $context)
    {
    }

    public function collection(Collection $rows): void
    {
        if (!$this->context->anneePap) {
            return;
        }

        $items = [];
        foreach ($rows as $index => $row) {
            $items[] = [
                'row' => $row,
                'line' => $index + 2,
                'niveau' => strtoupper(trim((string) ($row['niveau'] ?? ''))),
            ];
        }

        $order = [
            'OG' => 1,
            'OD' => 2,
            'AXE' => 3,
            'P' => 4,
            'SP' => 5,
            'A' => 6,
            'TACHE' => 7,
        ];

        usort($items, function ($a, $b) use ($order) {
            $wa = $order[$a['niveau']] ?? 99;
            $wb = $order[$b['niveau']] ?? 99;
            return $wa <=> $wb;
        });

        foreach ($items as $item) {
            $row = $item['row'];
            $line = $item['line'];
            $code = strtoupper(trim((string) ($row['code'] ?? '')));
            $niveau = strtoupper(trim((string) ($row['niveau'] ?? '')));
            $parentCode = strtoupper(trim((string) ($row['parent_code'] ?? '')));
            $libelle = trim((string) ($row['libelle'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));
            $structureCode = strtoupper(trim((string) ($row['responsable_structure_code'] ?? '')));
            $responsableEmail = strtolower(trim((string) ($row['responsable_user_email'] ?? '')));
            $statut = strtoupper(trim((string) ($row['statut'] ?? 'BROUILLON')));
            $ordre = (int) ($row['ordre'] ?? 0);
            $dateDebut = $row['date_debut_prevue'] ?? null;
            $dateFin = $row['date_fin_prevue'] ?? null;

            if ($code === '' || $niveau === '' || $libelle === '' || $structureCode === '') {
                $this->context->addError("Ligne {$line}: code/niveau/libelle/structure manquant.");
                continue;
            }

            if (!in_array($niveau, ['OG', 'OD', 'AXE', 'P', 'SP', 'A', 'TACHE'], true)) {
                $this->context->addError("Ligne {$line}: niveau invalide.");
                continue;
            }

            if ($niveau === 'OG' && $parentCode !== '') {
                $this->context->addError("Ligne {$line}: OG ne peut pas avoir de parent.");
                continue;
            }
            if ($niveau !== 'OG' && $parentCode === '') {
                $this->context->addError("Ligne {$line}: parent requis pour {$niveau}.");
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

            $parent = null;
            if ($parentCode !== '') {
                $parent = $this->context->elementByCode($parentCode);
                if (!$parent) {
                    $this->context->addError("Ligne {$line}: parent introuvable ({$parentCode}).");
                    continue;
                }
                $expectedParent = self::PARENT_MAP[$niveau] ?? null;
                if ($expectedParent && $parent->niveau !== $expectedParent) {
                    $this->context->addError("Ligne {$line}: parent invalide pour {$niveau}.");
                    continue;
                }
            }

            $element = PapElement::updateOrCreate(
                ['annee_pap_id' => $this->context->anneePap->id, 'code' => $code],
                [
                    'parent_id' => $parent?->id,
                    'niveau' => $niveau,
                    'libelle' => $libelle,
                    'description' => $description !== '' ? $description : null,
                    'responsable_structure_id' => $structure->id,
                    'responsable_user_id' => $responsableUserId,
                    'statut' => $statut ?: 'BROUILLON',
                    'ordre' => $ordre,
                    'date_debut_prevue' => $dateDebut ?: null,
                    'date_fin_prevue' => $dateFin ?: null,
                ]
            );

            if ($element->wasRecentlyCreated) {
                $this->context->inc('elements');
            }

            $this->context->elementsByCode[$code] = $element;
        }
    }
}
