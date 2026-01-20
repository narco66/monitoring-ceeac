<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dependance_taches', function (Blueprint $table) {
            $table->index('cible_tache_id', 'dependance_taches_cible_idx');
        });
    }

    public function down(): void
    {
        Schema::table('dependance_taches', function (Blueprint $table) {
            $table->dropIndex('dependance_taches_cible_idx');
        });
    }
};
