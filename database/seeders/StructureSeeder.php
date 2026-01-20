<?php

namespace Database\Seeders;

use App\Models\Structure;
use Illuminate\Database\Seeder;

class StructureSeeder extends Seeder
{
    public function run(): void
    {
        $commission = Structure::firstOrCreate([
            'nom' => 'Commission CEEAC',
            'type' => 'INSTITUTION',
            'code' => 'CEEAC',
            'parent_id' => null,
        ]);

        $directions = [
            ['nom' => 'Cabinet de la Presidence', 'type' => 'CABINET_PRESIDENCE', 'code' => 'PRES'],
            ['nom' => 'Cabinet de la Vice-Presidence', 'type' => 'CABINET_VP', 'code' => 'VP'],
            ['nom' => 'Audit Interne', 'type' => 'AUDIT_INTERNE', 'code' => 'AUDIT'],
            ['nom' => 'Direction Planification Programmes et Budget', 'type' => 'DIRECTION_APPUI', 'code' => 'DPPB'],
            ['nom' => 'Direction Systeme Information', 'type' => 'DIRECTION_APPUI', 'code' => 'DSI'],
            ['nom' => 'Direction Communication Relations Publiques', 'type' => 'DIRECTION_APPUI', 'code' => 'COM'],
            ['nom' => 'Direction Cooperation Mobilisation Ressources', 'type' => 'DIRECTION_APPUI', 'code' => 'DCMR'],
            ['nom' => 'Direction Ressources Humaines', 'type' => 'DIRECTION_APPUI', 'code' => 'DRH'],
            ['nom' => 'Direction Finances', 'type' => 'DIRECTION_APPUI', 'code' => 'DAF'],
            ['nom' => 'Departement Affaires Politiques, Paix et Securite', 'type' => 'DEPARTEMENT_TECHNIQUE', 'code' => 'DAPS'],
            ['nom' => 'Departement Marche Commun, Affaires Economiques, Monetaires et Financieres', 'type' => 'DEPARTEMENT_TECHNIQUE', 'code' => 'DMCEMF'],
            ['nom' => 'Departement Environnement, Ressources Naturelles, Agriculture et Developpement Rural', 'type' => 'DEPARTEMENT_TECHNIQUE', 'code' => 'DERNADR'],
            ['nom' => 'Departement Amenagement du Territoire et Infrastructures', 'type' => 'DEPARTEMENT_TECHNIQUE', 'code' => 'DATI'],
            ['nom' => 'Departement Promotion du Genre, Developpement Humain et Social', 'type' => 'DEPARTEMENT_TECHNIQUE', 'code' => 'DPGDHS'],
        ];

        foreach ($directions as $direction) {
            Structure::firstOrCreate(
                ['code' => $direction['code']],
                [
                    'nom' => $direction['nom'],
                    'type' => $direction['type'],
                    'parent_id' => $commission->id,
                ]
            );
        }
    }
}
