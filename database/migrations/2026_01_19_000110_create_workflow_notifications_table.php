<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workflow_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('objet_type', 120);
            $table->unsignedBigInteger('objet_id');
            $table->string('etat', 20);
            $table->string('action', 50)->nullable();
            $table->string('canal', 20)->default('in_app');
            $table->foreignId('destinataire_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('destinataire_email', 150)->nullable();
            $table->text('contenu')->nullable();
            $table->string('lien', 255)->nullable();
            $table->dateTime('date_limite')->nullable();
            $table->string('priorite', 20)->default('normal');
            $table->foreignId('declenche_par')->nullable()->constrained('users')->nullOnDelete();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_notifications');
    }
};
