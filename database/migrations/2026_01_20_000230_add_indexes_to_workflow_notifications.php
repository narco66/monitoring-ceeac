<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workflow_notifications', function (Blueprint $table) {
            $table->index(['objet_type', 'objet_id'], 'workflow_notifications_objet_idx');
            $table->index('destinataire_id', 'workflow_notifications_destinataire_idx');
            $table->index('priorite', 'workflow_notifications_priorite_idx');
            $table->index('etat', 'workflow_notifications_etat_idx');
            $table->index('created_at', 'workflow_notifications_created_at_idx');
        });
    }

    public function down(): void
    {
        Schema::table('workflow_notifications', function (Blueprint $table) {
            $table->dropIndex('workflow_notifications_objet_idx');
            $table->dropIndex('workflow_notifications_destinataire_idx');
            $table->dropIndex('workflow_notifications_priorite_idx');
            $table->dropIndex('workflow_notifications_etat_idx');
            $table->dropIndex('workflow_notifications_created_at_idx');
        });
    }
};
