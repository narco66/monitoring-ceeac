<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('journal_audits', function (Blueprint $table) {
            $table->index(['objet_type', 'objet_id'], 'journal_audits_objet_idx');
            $table->index('user_id', 'journal_audits_user_idx');
            $table->index('action', 'journal_audits_action_idx');
            $table->index('created_at', 'journal_audits_created_at_idx');
        });

        Schema::table('workflow_historiques', function (Blueprint $table) {
            $table->index(['objet_type', 'objet_id'], 'workflow_historiques_objet_idx');
            $table->index('user_id', 'workflow_historiques_user_idx');
            $table->index('etat_apres', 'workflow_historiques_etat_apres_idx');
            $table->index('created_at', 'workflow_historiques_created_at_idx');
        });

        Schema::table('workflow_versions', function (Blueprint $table) {
            $table->unique(['objet_type', 'objet_id', 'version'], 'workflow_versions_unique');
            $table->index(['objet_type', 'objet_id'], 'workflow_versions_objet_idx');
            $table->index('user_id', 'workflow_versions_user_idx');
        });
    }

    public function down(): void
    {
        Schema::table('workflow_versions', function (Blueprint $table) {
            $table->dropUnique('workflow_versions_unique');
            $table->dropIndex('workflow_versions_objet_idx');
            $table->dropIndex('workflow_versions_user_idx');
        });

        Schema::table('workflow_historiques', function (Blueprint $table) {
            $table->dropIndex('workflow_historiques_objet_idx');
            $table->dropIndex('workflow_historiques_user_idx');
            $table->dropIndex('workflow_historiques_etat_apres_idx');
            $table->dropIndex('workflow_historiques_created_at_idx');
        });

        Schema::table('journal_audits', function (Blueprint $table) {
            $table->dropIndex('journal_audits_objet_idx');
            $table->dropIndex('journal_audits_user_idx');
            $table->dropIndex('journal_audits_action_idx');
            $table->dropIndex('journal_audits_created_at_idx');
        });
    }
};
