<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('journal_audits', function (Blueprint $table) {
            $table->index('ip_address', 'journal_audits_ip_idx');
        });
    }

    public function down(): void
    {
        Schema::table('journal_audits', function (Blueprint $table) {
            $table->dropIndex('journal_audits_ip_idx');
        });
    }
};
