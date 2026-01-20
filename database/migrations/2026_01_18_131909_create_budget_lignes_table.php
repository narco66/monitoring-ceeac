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
        Schema::create('budget_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pap_element_id')->constrained('pap_elements')->cascadeOnDelete();
            $table->decimal('budget_ceeac', 18, 2)->default(0);
            $table->decimal('budget_partenaires', 18, 2)->default(0);
            $table->decimal('budget_total', 18, 2)->default(0);
            $table->string('devise', 10)->default('FCFA');
            $table->unsignedSmallInteger('annee')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_lignes');
    }
};
