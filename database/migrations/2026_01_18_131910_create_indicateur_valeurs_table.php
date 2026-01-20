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
        Schema::create('indicateur_valeurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicateur_id')->constrained('indicateurs')->cascadeOnDelete();
            $table->string('type_valeur', 30);
            $table->string('periode_type', 20)->nullable();
            $table->string('periode_ref', 20)->nullable();
            $table->string('valeur', 255);
            $table->decimal('valeur_numerique', 18, 4)->nullable();
            $table->text('commentaire')->nullable();
            $table->string('statut_validation', 20)->nullable();
            $table->timestamps();

            $table->unique(['indicateur_id', 'type_valeur', 'periode_ref'], 'indicateur_valeur_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicateur_valeurs');
    }
};
