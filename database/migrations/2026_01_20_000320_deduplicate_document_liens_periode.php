<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('document_liens')) {
            return;
        }

        $duplicatesPap = DB::table('document_liens')
            ->select('pap_element_id', 'periode_ref')
            ->whereNotNull('pap_element_id')
            ->whereNotNull('periode_ref')
            ->groupBy('pap_element_id', 'periode_ref')
            ->havingRaw('count(*) > 1')
            ->get();

        foreach ($duplicatesPap as $row) {
            $ids = DB::table('document_liens')
                ->where('pap_element_id', $row->pap_element_id)
                ->where('periode_ref', $row->periode_ref)
                ->orderByDesc('id')
                ->pluck('id')
                ->all();

            $keepId = array_shift($ids);
            if ($keepId && !empty($ids)) {
                DB::table('document_liens')->whereIn('id', $ids)->delete();
            }
        }

        $duplicatesInd = DB::table('document_liens')
            ->select('indicateur_id', 'periode_ref')
            ->whereNotNull('indicateur_id')
            ->whereNotNull('periode_ref')
            ->groupBy('indicateur_id', 'periode_ref')
            ->havingRaw('count(*) > 1')
            ->get();

        foreach ($duplicatesInd as $row) {
            $ids = DB::table('document_liens')
                ->where('indicateur_id', $row->indicateur_id)
                ->where('periode_ref', $row->periode_ref)
                ->orderByDesc('id')
                ->pluck('id')
                ->all();

            $keepId = array_shift($ids);
            if ($keepId && !empty($ids)) {
                DB::table('document_liens')->whereIn('id', $ids)->delete();
            }
        }
    }

    public function down(): void
    {
        // No rollback for deleted duplicates.
    }
};
