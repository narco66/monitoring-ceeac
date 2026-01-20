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
        Schema::create('dependance_taches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_tache_id')->constrained('pap_elements')->cascadeOnDelete();
            $table->foreignId('cible_tache_id')->constrained('pap_elements')->cascadeOnDelete();
            $table->string('type', 2)->default('FS');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dependance_taches');
    }
};
