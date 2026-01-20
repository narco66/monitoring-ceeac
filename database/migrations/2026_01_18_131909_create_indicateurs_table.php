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
        Schema::create('indicateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pap_element_id')->constrained('pap_elements')->cascadeOnDelete();
            $table->string('code', 50)->nullable();
            $table->text('libelle');
            $table->string('unite', 50);
            $table->text('formule')->nullable();
            $table->string('periodicite', 20);
            $table->text('source_verification');
            $table->foreignId('responsable_structure_id')->constrained('structures')->restrictOnDelete();
            $table->foreignId('responsable_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicateurs');
    }
};
