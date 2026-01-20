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
        Schema::create('execution_budgetaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_ligne_id')->constrained('budget_lignes')->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('periode_ref', 20)->nullable();
            $table->decimal('montant', 18, 2);
            $table->string('reference_piece', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('execution_budgetaires');
    }
};
