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
        Schema::create('hypotheses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pap_element_id')->constrained('pap_elements')->cascadeOnDelete();
            $table->text('libelle');
            $table->text('description')->nullable();
            $table->string('categorie', 30)->nullable();
            $table->foreignId('responsable_structure_id')->constrained('structures')->restrictOnDelete();
            $table->foreignId('responsable_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('statut', 20)->default('BROUILLON');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hypotheses');
    }
};
