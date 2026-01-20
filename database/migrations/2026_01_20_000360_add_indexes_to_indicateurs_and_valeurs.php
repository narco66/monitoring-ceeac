<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indicateurs', function (Blueprint $table) {
            $table->index('pap_element_id', 'indicateurs_pap_element_idx');
            $table->index('responsable_structure_id', 'indicateurs_structure_idx');
        });

        Schema::table('indicateur_valeurs', function (Blueprint $table) {
            $table->index('indicateur_id', 'indicateur_valeurs_indicateur_idx');
            $table->index(['indicateur_id', 'type_valeur'], 'indicateur_valeurs_type_idx');
            $table->index(['indicateur_id', 'periode_ref'], 'indicateur_valeurs_periode_idx');
        });
    }

    public function down(): void
    {
        Schema::table('indicateur_valeurs', function (Blueprint $table) {
            $table->dropIndex('indicateur_valeurs_indicateur_idx');
            $table->dropIndex('indicateur_valeurs_type_idx');
            $table->dropIndex('indicateur_valeurs_periode_idx');
        });

        Schema::table('indicateurs', function (Blueprint $table) {
            $table->dropIndex('indicateurs_pap_element_idx');
            $table->dropIndex('indicateurs_structure_idx');
        });
    }
};
