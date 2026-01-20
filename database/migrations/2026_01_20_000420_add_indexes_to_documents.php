<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->index('hash', 'documents_hash_idx');
            $table->index('uploaded_by', 'documents_uploaded_by_idx');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex('documents_hash_idx');
            $table->dropIndex('documents_uploaded_by_idx');
        });
    }
};
