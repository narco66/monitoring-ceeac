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
        Schema::create('mitigations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('risque_id')->constrained('risques')->cascadeOnDelete();
            $table->text('mesure');
            $table->foreignId('responsable_structure_id')->constrained('structures')->restrictOnDelete();
            $table->date('date_echeance')->nullable();
            $table->string('etat', 20)->default('PLANIFIEE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitigations');
    }
};
