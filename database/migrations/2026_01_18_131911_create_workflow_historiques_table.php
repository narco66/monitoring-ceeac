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
        Schema::create('workflow_historiques', function (Blueprint $table) {
            $table->id();
            $table->string('objet_type', 50);
            $table->unsignedBigInteger('objet_id');
            $table->string('etat_avant', 20);
            $table->string('etat_apres', 20);
            $table->text('commentaire')->nullable();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_historiques');
    }
};
