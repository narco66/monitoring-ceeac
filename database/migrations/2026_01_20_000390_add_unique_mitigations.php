<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE mitigations ADD UNIQUE mitigations_unique (risque_id, mesure(191))');
            return;
        }

        Schema::table('mitigations', function ($table) {
            $table->unique(['risque_id', 'mesure'], 'mitigations_unique');
        });
    }

    public function down(): void
    {
        Schema::table('mitigations', function ($table) {
            $table->dropUnique('mitigations_unique');
        });
    }
};
