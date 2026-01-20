<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mitigations', function (Blueprint $table) {
            $table->index('risque_id', 'mitigations_risque_idx');
        });
    }

    public function down(): void
    {
        Schema::table('mitigations', function (Blueprint $table) {
            $table->dropIndex('mitigations_risque_idx');
        });
    }
};
