<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('budget_lignes', function (Blueprint $table) {
            $table->unique('pap_element_id', 'budget_lignes_pap_element_unique');
        });
    }

    public function down(): void
    {
        Schema::table('budget_lignes', function (Blueprint $table) {
            $table->dropUnique('budget_lignes_pap_element_unique');
        });
    }
};
