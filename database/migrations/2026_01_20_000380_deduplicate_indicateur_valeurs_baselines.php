<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('indicateur_valeurs')) {
            return;
        }

        $types = ['BASELINE_N_1', 'CIBLE_N'];
        foreach ($types as $type) {
            $duplicates = DB::table('indicateur_valeurs')
                ->select('indicateur_id')
                ->where('type_valeur', $type)
                ->whereNull('periode_ref')
                ->groupBy('indicateur_id')
                ->havingRaw('count(*) > 1')
                ->pluck('indicateur_id');

            foreach ($duplicates as $indicateurId) {
                $ids = DB::table('indicateur_valeurs')
                    ->where('indicateur_id', $indicateurId)
                    ->where('type_valeur', $type)
                    ->whereNull('periode_ref')
                    ->orderByDesc('id')
                    ->pluck('id')
                    ->all();

                $keepId = array_shift($ids);
                if ($keepId && !empty($ids)) {
                    DB::table('indicateur_valeurs')->whereIn('id', $ids)->delete();
                }
            }
        }
    }

    public function down(): void
    {
        // No rollback for deleted duplicates.
    }
};
