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

        DB::table('document_liens')
            ->whereNotNull('pap_element_id')
            ->update(['lien_type' => 'pap_element']);

        DB::table('document_liens')
            ->whereNull('pap_element_id')
            ->whereNotNull('indicateur_id')
            ->update(['lien_type' => 'indicateur']);
    }

    public function down(): void
    {
        if (!Schema::hasTable('document_liens')) {
            return;
        }

        DB::table('document_liens')
            ->update(['lien_type' => null]);
    }
};
