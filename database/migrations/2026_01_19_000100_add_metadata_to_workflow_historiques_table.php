<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workflow_historiques', function (Blueprint $table) {
            $table->string('action', 50)->nullable()->after('etat_apres');
            $table->string('role', 100)->nullable()->after('action');
            $table->text('justification')->nullable()->after('commentaire');
            $table->json('meta')->nullable()->after('justification');
        });
    }

    public function down(): void
    {
        Schema::table('workflow_historiques', function (Blueprint $table) {
            $table->dropColumn(['action', 'role', 'justification', 'meta']);
        });
    }
};
