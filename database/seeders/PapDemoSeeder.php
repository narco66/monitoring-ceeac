<?php

namespace Database\Seeders;

use App\Models\AnneePap;
use App\Models\BudgetLigne;
use App\Models\DependanceTache;
use App\Models\Document;
use App\Models\DocumentLien;
use App\Models\ExecutionBudgetaire;
use App\Models\Indicateur;
use App\Models\IndicateurValeur;
use App\Models\Mitigation;
use App\Models\PapElement;
use App\Models\Planning;
use App\Models\Risque;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PapDemoSeeder extends Seeder
{
    public function run(): void
    {
        $annee = AnneePap::firstOrCreate(
            ['annee' => 2026],
            [
                'date_debut' => '2026-01-01',
                'date_fin' => '2026-12-31',
                'statut' => 'OUVERTE',
            ]
        );

        $dppb = Structure::where('code', 'DPPB')->first();
        $dsi = Structure::where('code', 'DSI')->first();
        $daf = Structure::where('code', 'DAF')->first();

        if (!$dppb || !$dsi || !$daf) {
            return;
        }

        $og = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'OG-1'],
            [
                'niveau' => 'OG',
                'libelle' => 'Integration regionale renforcee',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $od = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'OD-1'],
            [
                'parent_id' => $og->id,
                'niveau' => 'OD',
                'libelle' => 'Gouvernance communautaire efficiente',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $axe1 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'AXE-1'],
            [
                'parent_id' => $od->id,
                'niveau' => 'AXE',
                'libelle' => 'Planification et suivi des actions',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $axe2 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'AXE-2'],
            [
                'parent_id' => $od->id,
                'niveau' => 'AXE',
                'libelle' => 'Transformation numerique',
                'responsable_structure_id' => $dsi->id,
                'statut' => 'BROUILLON',
                'ordre' => 2,
            ]
        );

        $produit1 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'P-1'],
            [
                'parent_id' => $axe1->id,
                'niveau' => 'P',
                'libelle' => 'Outils de suivi renforces',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $produit2 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'P-2'],
            [
                'parent_id' => $axe2->id,
                'niveau' => 'P',
                'libelle' => 'Services numeriques operationnels',
                'responsable_structure_id' => $dsi->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $sp1 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'SP-1'],
            [
                'parent_id' => $produit1->id,
                'niveau' => 'SP',
                'libelle' => 'Tableaux de bord et reporting',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $sp2 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'SP-2'],
            [
                'parent_id' => $produit2->id,
                'niveau' => 'SP',
                'libelle' => 'Infrastructure et securite',
                'responsable_structure_id' => $dsi->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $activite1 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'A-1'],
            [
                'parent_id' => $sp1->id,
                'niveau' => 'A',
                'libelle' => 'Mise en place du module indicateurs',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $activite2 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'A-2'],
            [
                'parent_id' => $sp2->id,
                'niveau' => 'A',
                'libelle' => 'Renforcement de la securite applicative',
                'responsable_structure_id' => $dsi->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $t1 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'T-1'],
            [
                'parent_id' => $activite1->id,
                'niveau' => 'TACHE',
                'libelle' => 'Specification des indicateurs',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        $t2 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'T-2'],
            [
                'parent_id' => $activite1->id,
                'niveau' => 'TACHE',
                'libelle' => 'Developpement et tests',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
                'ordre' => 2,
            ]
        );

        $t3 = PapElement::firstOrCreate(
            ['annee_pap_id' => $annee->id, 'code' => 'T-3'],
            [
                'parent_id' => $activite2->id,
                'niveau' => 'TACHE',
                'libelle' => 'Audit de securite applicative',
                'responsable_structure_id' => $dsi->id,
                'statut' => 'BROUILLON',
                'ordre' => 1,
            ]
        );

        BudgetLigne::firstOrCreate(
            ['pap_element_id' => $activite1->id],
            [
                'budget_ceeac' => 15000000,
                'budget_partenaires' => 7000000,
                'budget_total' => 22000000,
                'devise' => 'FCFA',
                'annee' => $annee->annee,
                'statut' => 'BROUILLON',
            ]
        );

        BudgetLigne::firstOrCreate(
            ['pap_element_id' => $activite2->id],
            [
                'budget_ceeac' => 8000000,
                'budget_partenaires' => 4000000,
                'budget_total' => 12000000,
                'devise' => 'FCFA',
                'annee' => $annee->annee,
                'statut' => 'BROUILLON',
            ]
        );

        $budget1 = BudgetLigne::where('pap_element_id', $activite1->id)->first();
        if ($budget1) {
            ExecutionBudgetaire::firstOrCreate(
                ['budget_ligne_id' => $budget1->id, 'type' => 'PREVISION', 'periode_ref' => '2026-01', 'montant' => 20000000],
                ['reference_piece' => 'PREV-2026-01']
            );
            ExecutionBudgetaire::firstOrCreate(
                ['budget_ligne_id' => $budget1->id, 'type' => 'ENGAGEMENT', 'periode_ref' => '2026-02', 'montant' => 12000000],
                ['reference_piece' => 'ENG-2026-02']
            );
            ExecutionBudgetaire::firstOrCreate(
                ['budget_ligne_id' => $budget1->id, 'type' => 'DECAISSEMENT', 'periode_ref' => '2026-03', 'montant' => 6000000],
                ['reference_piece' => 'DEC-2026-03']
            );
        }

        $indAxe = Indicateur::firstOrCreate(
            ['pap_element_id' => $axe1->id, 'libelle' => 'Taux de mise en oeuvre'],
            [
                'code' => 'IOV-AXE1',
                'unite' => '%',
                'periodicite' => 'TRIMESTRIEL',
                'source_verification' => 'Rapports trimestriels',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
            ]
        );

        $indProd1 = Indicateur::firstOrCreate(
            ['pap_element_id' => $produit1->id, 'libelle' => 'Produits livrables valides'],
            [
                'code' => 'IOV-P1',
                'unite' => 'Nombre',
                'periodicite' => 'TRIMESTRIEL',
                'source_verification' => 'Rapports techniques',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
            ]
        );

        $indProd2 = Indicateur::firstOrCreate(
            ['pap_element_id' => $produit2->id, 'libelle' => 'Taux de disponibilite des services'],
            [
                'code' => 'IOV-P2',
                'unite' => '%',
                'periodicite' => 'TRIMESTRIEL',
                'source_verification' => 'Logs supervision',
                'responsable_structure_id' => $dsi->id,
                'statut' => 'BROUILLON',
            ]
        );

        $indAct = Indicateur::firstOrCreate(
            ['pap_element_id' => $activite1->id, 'libelle' => 'Nombre de livrables produits'],
            [
                'code' => 'IOV-A1',
                'unite' => 'Nombre',
                'periodicite' => 'TRIMESTRIEL',
                'source_verification' => 'PV et rapports',
                'responsable_structure_id' => $dppb->id,
                'statut' => 'BROUILLON',
            ]
        );

        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indAxe->id, 'type_valeur' => 'BASELINE_N_1', 'periode_ref' => null],
            ['valeur' => '20', 'valeur_numerique' => 20]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indAxe->id, 'type_valeur' => 'CIBLE_N', 'periode_ref' => null],
            ['valeur' => '80', 'valeur_numerique' => 80]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indAxe->id, 'type_valeur' => 'REALISATION', 'periode_ref' => '2026-T1'],
            ['periode_type' => 'TRIMESTRE', 'valeur' => '35', 'valeur_numerique' => 35]
        );

        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indProd1->id, 'type_valeur' => 'BASELINE_N_1', 'periode_ref' => null],
            ['valeur' => '1', 'valeur_numerique' => 1]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indProd1->id, 'type_valeur' => 'CIBLE_N', 'periode_ref' => null],
            ['valeur' => '4', 'valeur_numerique' => 4]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indProd1->id, 'type_valeur' => 'REALISATION', 'periode_ref' => '2026-T1'],
            ['periode_type' => 'TRIMESTRE', 'valeur' => '2', 'valeur_numerique' => 2]
        );

        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indProd2->id, 'type_valeur' => 'BASELINE_N_1', 'periode_ref' => null],
            ['valeur' => '90', 'valeur_numerique' => 90]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indProd2->id, 'type_valeur' => 'CIBLE_N', 'periode_ref' => null],
            ['valeur' => '98', 'valeur_numerique' => 98]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indProd2->id, 'type_valeur' => 'REALISATION', 'periode_ref' => '2026-T1'],
            ['periode_type' => 'TRIMESTRE', 'valeur' => '92', 'valeur_numerique' => 92]
        );

        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indAct->id, 'type_valeur' => 'BASELINE_N_1', 'periode_ref' => null],
            ['valeur' => '0', 'valeur_numerique' => 0]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indAct->id, 'type_valeur' => 'CIBLE_N', 'periode_ref' => null],
            ['valeur' => '5', 'valeur_numerique' => 5]
        );
        IndicateurValeur::firstOrCreate(
            ['indicateur_id' => $indAct->id, 'type_valeur' => 'REALISATION', 'periode_ref' => '2026-T1'],
            ['periode_type' => 'TRIMESTRE', 'valeur' => '2', 'valeur_numerique' => 2]
        );

        $risque = Risque::firstOrCreate(
            ['pap_element_id' => $produit1->id, 'libelle' => 'Retard dans la collecte des donnees'],
            [
                'categorie' => 'OPERATIONNEL',
                'probabilite' => 'MOYENNE',
                'impact' => 'ELEVEE',
                'criticite' => 'CRITIQUE',
                'etat' => 'OUVERT',
            ]
        );

        Mitigation::firstOrCreate(
            ['risque_id' => $risque->id, 'mesure' => 'Plan de relance et calendrier de collecte'],
            [
                'responsable_structure_id' => $dppb->id,
                'date_echeance' => '2026-06-30',
                'etat' => 'EN_COURS',
            ]
        );

        $risque2 = Risque::firstOrCreate(
            ['pap_element_id' => $activite2->id, 'libelle' => 'Indisponibilite temporaire des serveurs'],
            [
                'categorie' => 'TECHNIQUE',
                'probabilite' => 'FAIBLE',
                'impact' => 'MOYEN',
                'criticite' => 'MOYENNE',
                'etat' => 'OUVERT',
            ]
        );

        Mitigation::firstOrCreate(
            ['risque_id' => $risque2->id, 'mesure' => 'Plan de redondance et sauvegardes'],
            [
                'responsable_structure_id' => $dsi->id,
                'date_echeance' => '2026-09-30',
                'etat' => 'PLANIFIEE',
            ]
        );

        Planning::firstOrCreate(
            ['pap_element_id' => $activite1->id],
            [
                'date_debut' => '2026-01-15',
                'date_fin' => '2026-04-30',
                'duree' => 105,
                'jalon' => false,
                'progression' => 40,
            ]
        );
        Planning::firstOrCreate(
            ['pap_element_id' => $t1->id],
            [
                'date_debut' => '2026-01-15',
                'date_fin' => '2026-02-15',
                'duree' => 31,
                'jalon' => false,
                'progression' => 100,
            ]
        );
        Planning::firstOrCreate(
            ['pap_element_id' => $t2->id],
            [
                'date_debut' => '2026-02-16',
                'date_fin' => '2026-04-30',
                'duree' => 74,
                'jalon' => false,
                'progression' => 20,
            ]
        );

        Planning::firstOrCreate(
            ['pap_element_id' => $activite2->id],
            [
                'date_debut' => '2026-03-01',
                'date_fin' => '2026-06-30',
                'duree' => 121,
                'jalon' => false,
                'progression' => 15,
            ]
        );

        Planning::firstOrCreate(
            ['pap_element_id' => $t3->id],
            [
                'date_debut' => '2026-03-01',
                'date_fin' => '2026-03-31',
                'duree' => 31,
                'jalon' => false,
                'progression' => 60,
            ]
        );

        DependanceTache::firstOrCreate([
            'source_tache_id' => $t1->id,
            'cible_tache_id' => $t2->id,
            'type' => 'FS',
        ]);

        $doc1 = $this->createGedDocument('pv_livraison_indicateurs.txt', 'PV', 'PV livraison indicateurs T1');
        $doc2 = $this->createGedDocument('rapport_securite.txt', 'Rapport', 'Rapport securite T1');
        $doc3 = $this->createGedDocument('preuve_execution_budget.txt', 'Justificatif', 'Justificatif execution budget');

        if ($doc1) {
            DocumentLien::firstOrCreate(
                ['document_id' => $doc1->id, 'indicateur_id' => $indAct->id, 'periode_ref' => '2026-T1'],
                ['description' => 'Justificatif realisation indicateur A-1']
            );
        }

        if ($doc2) {
            DocumentLien::firstOrCreate(
                ['document_id' => $doc2->id, 'pap_element_id' => $activite2->id],
                ['description' => 'Rapport securite activite A-2']
            );
        }

        if ($doc3) {
            DocumentLien::firstOrCreate(
                ['document_id' => $doc3->id, 'pap_element_id' => $activite1->id, 'periode_ref' => '2026-03'],
                ['description' => 'Justificatif execution budget A-1']
            );
        }
    }

    private function createGedDocument(string $filename, string $type, string $content): ?Document
    {
        $uploaderId = User::query()->value('id');
        if (!$uploaderId) {
            return null;
        }

        $path = 'ged/' . $filename;
        if (!Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, $content);
        }

        $fullPath = Storage::disk('public')->path($path);
        if (!is_file($fullPath)) {
            return null;
        }

        $hash = hash_file('sha256', $fullPath);
        $size = filesize($fullPath) ?: 0;

        return Document::firstOrCreate(
            ['hash' => $hash],
            [
                'nom' => $filename,
                'type_document' => $type,
                'chemin_stockage' => $path,
                'taille' => $size,
                'mime_type' => 'text/plain',
                'uploaded_by' => $uploaderId,
                'statut' => 'BROUILLON',
            ]
        );
    }
}
