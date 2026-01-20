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
        Schema::table('plannings', function (Blueprint $table) {
            $table->string('periode_type', 20)->nullable()->after('date_fin');
            $table->string('periode_ref', 20)->nullable()->after('periode_type');
            $table->string('statut_execution', 20)->default('NON_DEMARREE')->after('jalon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plannings', function (Blueprint $table) {
            $table->dropColumn(['periode_type', 'periode_ref', 'statut_execution']);
        });
    }
};
