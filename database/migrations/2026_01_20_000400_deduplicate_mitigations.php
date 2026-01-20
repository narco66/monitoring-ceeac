<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mitigations')) {
            return;
        }

        $duplicates = DB::table('mitigations')
            ->select('risque_id', 'mesure')
            ->groupBy('risque_id', 'mesure')
            ->havingRaw('count(*) > 1')
            ->get();

        foreach ($duplicates as $row) {
            $ids = DB::table('mitigations')
                ->where('risque_id', $row->risque_id)
                ->where('mesure', $row->mesure)
                ->orderByDesc('id')
                ->pluck('id')
                ->all();

            $keepId = array_shift($ids);
            if ($keepId && !empty($ids)) {
                DB::table('mitigations')->whereIn('id', $ids)->delete();
            }
        }
    }

    public function down(): void
    {
        // No rollback for deleted duplicates.
    }
};
