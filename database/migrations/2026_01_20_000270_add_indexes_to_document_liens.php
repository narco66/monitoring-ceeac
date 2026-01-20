<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_liens', function (Blueprint $table) {
            $table->index('pap_element_id', 'document_liens_pap_element_idx');
            $table->index(['pap_element_id', 'periode_ref'], 'document_liens_pap_periode_idx');
            $table->index(['indicateur_id', 'periode_ref'], 'document_liens_indicateur_periode_idx');
        });
    }

    public function down(): void
    {
        Schema::table('document_liens', function (Blueprint $table) {
            $table->dropIndex('document_liens_pap_element_idx');
            $table->dropIndex('document_liens_pap_periode_idx');
            $table->dropIndex('document_liens_indicateur_periode_idx');
        });
    }
};
