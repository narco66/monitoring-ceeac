<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('document_liens')) {
            $duplicates = DB::table('document_liens')
                ->select('document_id')
                ->groupBy('document_id')
                ->havingRaw('count(*) > 1')
                ->pluck('document_id');

            foreach ($duplicates as $documentId) {
                $ids = DB::table('document_liens')
                    ->where('document_id', $documentId)
                    ->orderBy('id')
                    ->pluck('id')
                    ->all();

                $keepId = array_shift($ids);
                if ($keepId && !empty($ids)) {
                    DB::table('document_liens')
                        ->where('document_id', $documentId)
                        ->whereIn('id', $ids)
                        ->delete();
                }
            }
        }

        Schema::table('document_liens', function (Blueprint $table) {
            $table->unique('document_id', 'document_liens_document_unique');
        });
    }

    public function down(): void
    {
        Schema::table('document_liens', function (Blueprint $table) {
            $table->dropUnique('document_liens_document_unique');
        });
    }
};
