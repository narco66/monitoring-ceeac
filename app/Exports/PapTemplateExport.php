<?php

namespace App\Exports;

use App\Exports\Sheets\TemplateSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PapTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'PAP' => new TemplateSheet('PAP', [
                'annee',
                'code',
                'niveau',
                'parent_code',
                'libelle',
                'description',
                'responsable_structure_code',
                'responsable_user_email',
                'statut',
                'ordre',
                'date_debut_prevue',
                'date_fin_prevue',
            ]),
            'INDICATEURS' => new TemplateSheet('INDICATEURS', [
                'element_code',
                'indicateur_code',
                'indicateur_libelle',
                'unite',
                'formule',
                'periodicite',
                'source_verification',
                'responsable_structure_code',
                'responsable_user_email',
                'statut',
            ]),
            'INDICATEUR_VALEURS' => new TemplateSheet('INDICATEUR_VALEURS', [
                'element_code',
                'indicateur_code',
                'indicateur_libelle',
                'type_valeur',
                'periode_type',
                'periode_ref',
                'valeur',
                'valeur_numerique',
                'commentaire',
                'statut_validation',
            ]),
            'BUDGETS' => new TemplateSheet('BUDGETS', [
                'element_code',
                'budget_ceeac',
                'budget_partenaires',
                'budget_total',
                'devise',
                'annee',
                'statut',
            ]),
            'EXECUTIONS' => new TemplateSheet('EXECUTIONS', [
                'element_code',
                'type',
                'periode_ref',
                'montant',
                'reference_piece',
            ]),
            'RISQUES' => new TemplateSheet('RISQUES', [
                'element_code',
                'libelle',
                'categorie',
                'probabilite',
                'impact',
                'criticite',
                'etat',
            ]),
            'MITIGATIONS' => new TemplateSheet('MITIGATIONS', [
                'element_code',
                'risque_libelle',
                'mesure',
                'responsable_structure_code',
                'date_echeance',
                'etat',
            ]),
            'HYPOTHESES' => new TemplateSheet('HYPOTHESES', [
                'element_code',
                'libelle',
                'description',
                'categorie',
                'responsable_structure_code',
                'responsable_user_email',
                'statut',
            ]),
            'PLANNINGS' => new TemplateSheet('PLANNINGS', [
                'element_code',
                'date_debut',
                'date_fin',
                'periode_type',
                'periode_ref',
                'duree',
                'jalon',
                'progression',
                'statut_execution',
            ]),
            'DEPENDANCES' => new TemplateSheet('DEPENDANCES', [
                'source_code',
                'cible_code',
                'type',
            ]),
            'GED_LIENS' => new TemplateSheet('GED_LIENS', [
                'document_nom',
                'type_document',
                'document_hash',
                'lien_type',
                'pap_element_code',
                'indicateur_code',
                'periode_ref',
                'description',
            ]),
        ];
    }
}
