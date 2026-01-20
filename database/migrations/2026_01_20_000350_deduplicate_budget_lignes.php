<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('budget_lignes')) {
            return;
        }

        $duplicates = DB::table('budget_lignes')
            ->select('pap_element_id')
            ->groupBy('pap_element_id')
            ->havingRaw('count(*) > 1')
            ->pluck('pap_element_id');

        foreach ($duplicates as $papElementId) {
            $ids = DB::table('budget_lignes')
                ->where('pap_element_id', $papElementId)
                ->orderByDesc('id')
                ->pluck('id')
                ->all();

            $keepId = array_shift($ids);
            if ($keepId && !empty($ids)) {
                DB::table('budget_lignes')
                    ->whereIn('id', $ids)
                    ->delete();
            }
        }
    }

    public function down(): void
    {
        // No rollback for deleted duplicates.
    }
};
