<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dependance_taches', function (Blueprint $table) {
            $table->unique(['source_tache_id', 'cible_tache_id', 'type'], 'dependance_taches_unique');
            $table->index('source_tache_id', 'dependance_taches_source_idx');
        });
    }

    public function down(): void
    {
        Schema::table('dependance_taches', function (Blueprint $table) {
            $table->dropUnique('dependance_taches_unique');
            $table->dropIndex('dependance_taches_source_idx');
        });
    }
};
