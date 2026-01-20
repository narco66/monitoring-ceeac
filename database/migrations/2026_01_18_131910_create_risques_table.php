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
        Schema::create('risques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pap_element_id')->constrained('pap_elements')->cascadeOnDelete();
            $table->text('libelle');
            $table->string('categorie', 20);
            $table->string('probabilite', 20);
            $table->string('impact', 20);
            $table->string('criticite', 20)->nullable();
            $table->string('etat', 20)->default('OUVERT');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risques');
    }
};
