<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('execution_budgetaires', function (Blueprint $table) {
            $table->index(['type', 'budget_ligne_id'], 'execution_budgetaires_type_budget_idx');
        });

        Schema::table('plannings', function (Blueprint $table) {
            $table->index(['pap_element_id', 'date_fin'], 'plannings_pap_date_fin_idx');
            $table->index(['progression', 'date_fin'], 'plannings_progression_date_fin_idx');
        });

        Schema::table('risques', function (Blueprint $table) {
            $table->index(['pap_element_id', 'criticite'], 'risques_pap_criticite_idx');
        });
    }

    public function down(): void
    {
        Schema::table('risques', function (Blueprint $table) {
            $table->dropIndex('risques_pap_criticite_idx');
        });

        Schema::table('plannings', function (Blueprint $table) {
            $table->dropIndex('plannings_pap_date_fin_idx');
            $table->dropIndex('plannings_progression_date_fin_idx');
        });

        Schema::table('execution_budgetaires', function (Blueprint $table) {
            $table->dropIndex('execution_budgetaires_type_budget_idx');
        });
    }
};
