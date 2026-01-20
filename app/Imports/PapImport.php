<?php

namespace App\Imports;

use App\Models\AnneePap;
use App\Models\BudgetLigne;
use App\Models\Indicateur;
use App\Models\IndicateurValeur;
use App\Models\PapElement;
use App\Models\Structure;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PapImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private int $createdElements = 0;
    private int $createdBudgets = 0;
    private int $createdIndicateurs = 0;
    private array $errors = [];

    public function __construct(private int $anneePapId)
    {
    }

    public function collection(Collection $rows): void
    {
            $anneePap = AnneePap::find($this->anneePapId);
            if (!$anneePap) {
                $this->errors[] = "Annee PAP invalide.";
                return;
            }

        foreach ($rows as $index => $row) {
            $code = trim((string) ($row['code'] ?? ''));
            if ($code === '') {
                continue;
            }

            $niveau = strtoupper(trim((string) ($row['niveau'] ?? '')));
            $parentCode = trim((string) ($row['parent_code'] ?? ''));
            $libelle = trim((string) ($row['libelle'] ?? ''));
            $structureCode = trim((string) ($row['responsable_structure_code'] ?? ''));

            if ($niveau === '' || $libelle === '') {
                $this->errors[] = "Ligne " . ($index + 2) . ": niveau ou libelle manquant.";
                continue;
            }

            $structure = $structureCode !== ''
                ? Structure::where('code', $structureCode)->first()
                : null;

            if (!$structure) {
                $this->errors[] = "Ligne " . ($index + 2) . ": structure introuvable.";
                continue;
            }

            $parent = null;
            if ($parentCode !== '') {
                $parent = PapElement::where('annee_pap_id', $anneePap->id)
                    ->where('code', $parentCode)
                    ->first();
                if (!$parent) {
                    $this->errors[] = "Ligne " . ($index + 2) . ": parent introuvable.";
                    continue;
                }
            }

            $element = PapElement::firstOrCreate(
                ['annee_pap_id' => $anneePap->id, 'code' => $code],
                [
                    'parent_id' => $parent?->id,
                    'niveau' => $niveau,
                    'libelle' => $libelle,
                    'responsable_structure_id' => $structure->id,
                    'statut' => 'BROUILLON',
                ]
            );

            if ($element->wasRecentlyCreated) {
                $this->createdElements++;
            }

            $budgetCeeac = (float) ($row['budget_ceeac'] ?? 0);
            $budgetPartenaires = (float) ($row['budget_partenaires'] ?? 0);
            if ($budgetCeeac > 0 || $budgetPartenaires > 0) {
                $budget = BudgetLigne::firstOrCreate(
                    ['pap_element_id' => $element->id],
                    [
                        'budget_ceeac' => $budgetCeeac,
                        'budget_partenaires' => $budgetPartenaires,
                        'budget_total' => $budgetCeeac + $budgetPartenaires,
                        'devise' => 'FCFA',
                        'annee' => $anneePap->annee,
                    ]
                );

                if ($budget->wasRecentlyCreated) {
                    $this->createdBudgets++;
                }
            }

            $indicateurLibelle = trim((string) ($row['indicateur_libelle'] ?? ''));
            if ($indicateurLibelle !== '') {
                $indicateur = Indicateur::firstOrCreate(
                    ['pap_element_id' => $element->id, 'libelle' => $indicateurLibelle],
                    [
                        'unite' => trim((string) ($row['indicateur_unite'] ?? '')),
                        'periodicite' => 'ANNUEL',
                        'source_verification' => trim((string) ($row['source_verification'] ?? '')),
                        'responsable_structure_id' => $structure->id,
                    ]
                );

                if ($indicateur->wasRecentlyCreated) {
                    $this->createdIndicateurs++;
                }

                $baseline = trim((string) ($row['baseline_n_1'] ?? ''));
                if ($baseline !== '') {
                    IndicateurValeur::firstOrCreate(
                        ['indicateur_id' => $indicateur->id, 'type_valeur' => 'BASELINE_N_1', 'periode_ref' => null],
                        ['valeur' => $baseline]
                    );
                }

                $cible = trim((string) ($row['cible_n'] ?? ''));
                if ($cible !== '') {
                    IndicateurValeur::firstOrCreate(
                        ['indicateur_id' => $indicateur->id, 'type_valeur' => 'CIBLE_N', 'periode_ref' => null],
                        ['valeur' => $cible]
                    );
                }
            }
        }
    }

    public function summary(): array
    {
        return [
            'elements' => $this->createdElements,
            'budgets' => $this->createdBudgets,
            'indicateurs' => $this->createdIndicateurs,
            'errors' => $this->errors,
        ];
    }
}
