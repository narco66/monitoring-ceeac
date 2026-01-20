<?php

namespace Database\Seeders;

use App\Models\Structure;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersTestSeeder extends Seeder
{
    public function run(): void
    {
        $structures = Structure::query()
            ->whereIn('code', [
                'PRES',
                'VP',
                'AUDIT',
                'DPPB',
                'DSI',
                'DAF',
                'COM',
                'DCMR',
                'DRH',
                'DAPS',
                'DMCEMF',
                'DERNADR',
                'DATI',
                'DPGDHS',
            ])
            ->get()
            ->keyBy('code');

        $defaultStructureId = $structures->get('DPPB')?->id;

        $password = Hash::make('Password123!');

        $users = [
            [
                'name' => 'Admin SI',
                'email' => 'admin@ceeac.int',
                'role' => 'Admin',
                'structure_code' => 'DSI',
            ],
            [
                'name' => 'President Commission',
                'email' => 'president@ceeac.int',
                'role' => 'Presidence',
                'structure_code' => 'PRES',
            ],
            [
                'name' => 'Vice President Commission',
                'email' => 'vicepresident@ceeac.int',
                'role' => 'VicePresidence',
                'structure_code' => 'VP',
            ],
            [
                'name' => 'Commissaire Affaires Politiques',
                'email' => 'commissaire.apps@ceeac.int',
                'role' => 'Commissaire',
                'structure_code' => 'DAPS',
            ],
            [
                'name' => 'Commissaire Marche Commun',
                'email' => 'commissaire.mc@ceeac.int',
                'role' => 'Commissaire',
                'structure_code' => 'DMCEMF',
            ],
            [
                'name' => 'Commissaire Environnement et Agriculture',
                'email' => 'commissaire.environnement@ceeac.int',
                'role' => 'Commissaire',
                'structure_code' => 'DERNADR',
            ],
            [
                'name' => 'Commissaire Amenagement et Infrastructures',
                'email' => 'commissaire.infra@ceeac.int',
                'role' => 'Commissaire',
                'structure_code' => 'DATI',
            ],
            [
                'name' => 'Commissaire Genre et Developpement Humain',
                'email' => 'commissaire.genre@ceeac.int',
                'role' => 'Commissaire',
                'structure_code' => 'DPGDHS',
            ],
            [
                'name' => 'Secretaire General',
                'email' => 'sg@ceeac.int',
                'role' => 'SG',
                'structure_code' => 'DPPB',
            ],
            [
                'name' => 'Directeur DPPB',
                'email' => 'dppb@ceeac.int',
                'role' => 'DPPB',
                'structure_code' => 'DPPB',
            ],
            [
                'name' => 'Directeur DAF',
                'email' => 'daf@ceeac.int',
                'role' => 'DAF',
                'structure_code' => 'DAF',
            ],
            [
                'name' => 'Directeur DSI',
                'email' => 'dsi@ceeac.int',
                'role' => 'DSI',
                'structure_code' => 'DSI',
            ],
            [
                'name' => 'Responsable Direction Technique',
                'email' => 'directiontech@ceeac.int',
                'role' => 'DirectionTech',
                'structure_code' => 'COM',
            ],
            [
                'name' => 'Auditeur Interne',
                'email' => 'audit@ceeac.int',
                'role' => 'Audit',
                'structure_code' => 'AUDIT',
            ],
            [
                'name' => 'Partenaire Technique',
                'email' => 'partenaire@ceeac.int',
                'role' => 'Partenaire',
                'structure_code' => 'DCMR',
            ],
        ];

        foreach ($users as $item) {
            $structureId = $structures->get($item['structure_code'])?->id ?? $defaultStructureId;
            if (!$structureId) {
                continue;
            }

            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => $password,
                    'structure_id' => $structureId,
                ]
            );

            $role = Role::firstWhere('name', $item['role']);
            if ($role) {
                $user->syncRoles([$role->name]);
            }
        }
    }
}
