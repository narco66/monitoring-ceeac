<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'annee_pap.view', 'annee_pap.create', 'annee_pap.update', 'annee_pap.delete', 'annee_pap.validate',
            'structures.view', 'structures.create', 'structures.update', 'structures.delete',
            'pap_elements.view', 'pap_elements.create', 'pap_elements.update', 'pap_elements.delete', 'pap_elements.validate',
            'indicateurs.view', 'indicateurs.create', 'indicateurs.update', 'indicateurs.delete', 'indicateurs.validate',
            'budgets.view', 'budgets.create', 'budgets.update', 'budgets.delete', 'budgets.validate',
            'risques.view', 'risques.create', 'risques.update', 'risques.delete', 'risques.validate',
            'hypotheses.view', 'hypotheses.create', 'hypotheses.update', 'hypotheses.delete', 'hypotheses.validate',
            'mitigations.view', 'mitigations.create', 'mitigations.update', 'mitigations.delete',
            'documents.view', 'documents.create', 'documents.update', 'documents.delete', 'documents.validate',
            'planning.view', 'planning.create', 'planning.update', 'planning.delete',
            'reports.view', 'reports.export',
            'audit.view',
            'admin.users.view', 'admin.roles.manage', 'admin.settings.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $roles = [
            'Admin' => $permissions,
            'DSI' => $permissions,
            'SG' => [
                'annee_pap.view', 'annee_pap.create', 'annee_pap.update', 'annee_pap.validate',
                'structures.view',
                'pap_elements.view', 'pap_elements.create', 'pap_elements.update', 'pap_elements.validate',
                'indicateurs.view', 'indicateurs.create', 'indicateurs.update', 'indicateurs.validate',
                'budgets.view', 'budgets.create', 'budgets.update', 'budgets.validate',
                'risques.view', 'risques.create', 'risques.update', 'risques.validate',
                'hypotheses.view', 'hypotheses.create', 'hypotheses.update', 'hypotheses.validate',
                'mitigations.view', 'mitigations.create', 'mitigations.update',
                'documents.view', 'documents.create', 'documents.update', 'documents.validate',
                'planning.view', 'planning.create', 'planning.update',
                'reports.view', 'reports.export',
                'audit.view',
            ],
            'DPPB' => [
                'annee_pap.view', 'annee_pap.create', 'annee_pap.update', 'annee_pap.validate',
                'structures.view',
                'pap_elements.view', 'pap_elements.create', 'pap_elements.update', 'pap_elements.validate',
                'indicateurs.view', 'indicateurs.create', 'indicateurs.update', 'indicateurs.validate',
                'budgets.view', 'budgets.create', 'budgets.update', 'budgets.validate',
                'risques.view', 'risques.create', 'risques.update', 'risques.validate',
                'hypotheses.view', 'hypotheses.create', 'hypotheses.update', 'hypotheses.validate',
                'mitigations.view', 'mitigations.create', 'mitigations.update',
                'documents.view', 'documents.create', 'documents.update', 'documents.validate',
                'planning.view', 'planning.create', 'planning.update',
                'reports.view', 'reports.export',
                'audit.view',
            ],
            'DAF' => [
                'budgets.view', 'budgets.create', 'budgets.update', 'budgets.validate',
                'reports.view', 'reports.export',
                'audit.view',
            ],
            'Presidence' => [
                'pap_elements.view',
                'indicateurs.view',
                'budgets.view',
                'risques.view',
                'hypotheses.view',
                'planning.view',
                'documents.view',
                'reports.view', 'reports.export',
            ],
            'VicePresidence' => [
                'pap_elements.view',
                'indicateurs.view',
                'budgets.view',
                'risques.view',
                'hypotheses.view',
                'planning.view',
                'documents.view',
                'reports.view', 'reports.export',
            ],
            'Commissaire' => [
                'pap_elements.view',
                'indicateurs.view',
                'budgets.view',
                'risques.view',
                'hypotheses.view',
                'planning.view',
                'documents.view',
                'reports.view', 'reports.export',
            ],
            'DirectionTech' => [
                'pap_elements.view', 'pap_elements.create', 'pap_elements.update',
                'indicateurs.view', 'indicateurs.create', 'indicateurs.update',
                'budgets.view',
                'risques.view', 'risques.create', 'risques.update',
                'hypotheses.view', 'hypotheses.create', 'hypotheses.update',
                'mitigations.view', 'mitigations.create', 'mitigations.update',
                'documents.view', 'documents.create', 'documents.update', 'documents.validate',
                'planning.view', 'planning.create', 'planning.update',
                'reports.view',
            ],
            'Audit' => [
                'pap_elements.view',
                'indicateurs.view',
                'budgets.view',
                'risques.view',
                'hypotheses.view',
                'documents.view',
                'planning.view',
                'reports.view', 'reports.export',
                'audit.view',
            ],
            'Partenaire' => [
                'pap_elements.view',
                'indicateurs.view',
                'budgets.view',
                'hypotheses.view',
                'reports.view',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }
}
