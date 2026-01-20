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
        Schema::create('pap_elements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annee_pap_id')->constrained('annee_paps')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('pap_elements')->nullOnDelete();
            $table->string('code', 50);
            $table->string('niveau', 20);
            $table->text('libelle');
            $table->longText('description')->nullable();
            $table->foreignId('responsable_structure_id')->constrained('structures')->restrictOnDelete();
            $table->foreignId('responsable_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('statut', 20)->default('BROUILLON');
            $table->unsignedInteger('ordre')->default(0);
            $table->date('date_debut_prevue')->nullable();
            $table->date('date_fin_prevue')->nullable();
            $table->timestamps();

            $table->unique(['annee_pap_id', 'code']);
            $table->index(['annee_pap_id', 'niveau']);
            $table->index('responsable_structure_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pap_elements');
    }
};
