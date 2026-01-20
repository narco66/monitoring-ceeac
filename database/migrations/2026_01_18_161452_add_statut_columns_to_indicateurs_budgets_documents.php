<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('indicateurs', function (Blueprint $table) {
            $table->string('statut', 20)->default('BROUILLON')->after('responsable_user_id');
        });

        Schema::table('budget_lignes', function (Blueprint $table) {
            $table->string('statut', 20)->default('BROUILLON')->after('annee');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->string('statut', 20)->default('BROUILLON')->after('uploaded_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('indicateurs', function (Blueprint $table) {
            $table->dropColumn('statut');
        });

        Schema::table('budget_lignes', function (Blueprint $table) {
            $table->dropColumn('statut');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
};
