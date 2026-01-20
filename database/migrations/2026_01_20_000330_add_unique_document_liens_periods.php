<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_liens', function (Blueprint $table) {
            $table->unique(['pap_element_id', 'periode_ref'], 'document_liens_pap_periode_unique');
            $table->unique(['indicateur_id', 'periode_ref'], 'document_liens_indicateur_periode_unique');
        });
    }

    public function down(): void
    {
        Schema::table('document_liens', function (Blueprint $table) {
            $table->dropUnique('document_liens_pap_periode_unique');
            $table->dropUnique('document_liens_indicateur_periode_unique');
        });
    }
};
