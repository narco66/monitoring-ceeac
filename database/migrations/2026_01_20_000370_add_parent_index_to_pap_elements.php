<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pap_elements', function (Blueprint $table) {
            $table->index('parent_id', 'pap_elements_parent_idx');
        });
    }

    public function down(): void
    {
        Schema::table('pap_elements', function (Blueprint $table) {
            $table->dropIndex('pap_elements_parent_idx');
        });
    }
};
