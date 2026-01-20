<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $map = [
            'BROUILLON' => 'S0',
            'SOUMIS' => 'S1',
            'EN_REVUE' => 'S2',
            'VALIDE' => 'S3',
            'VERROUILLE' => 'S4',
            'RECTIFIE' => 'S6',
        ];

        foreach ($map as $from => $to) {
            DB::table('pap_elements')->where('statut', $from)->update(['statut' => $to]);
            DB::table('indicateurs')->where('statut', $from)->update(['statut' => $to]);
            DB::table('budget_lignes')->where('statut', $from)->update(['statut' => $to]);
            DB::table('documents')->where('statut', $from)->update(['statut' => $to]);
            DB::table('hypotheses')->where('statut', $from)->update(['statut' => $to]);
            DB::table('indicateur_valeurs')->where('statut_validation', $from)->update(['statut_validation' => $to]);
        }
    }

    public function down(): void
    {
        // Non reversible: les statuts Sx sont normalises.
    }
};
