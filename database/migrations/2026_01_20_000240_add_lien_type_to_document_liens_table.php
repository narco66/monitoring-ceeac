<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('document_liens') || Schema::hasColumn('document_liens', 'lien_type')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE document_liens ADD lien_type VARCHAR(20) NULL AFTER description');
            return;
        }

        Schema::table('document_liens', function ($table) {
            $table->string('lien_type', 20)->nullable();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('document_liens') || !Schema::hasColumn('document_liens', 'lien_type')) {
            return;
        }

        Schema::table('document_liens', function ($table) {
            $table->dropColumn('lien_type');
        });
    }
};
