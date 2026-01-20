<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mitigations')) {
            return;
        }

        if (!Schema::hasColumn('mitigations', 'mesure_hash')) {
            Schema::table('mitigations', function (Blueprint $table) {
                $table->string('mesure_hash', 64)->nullable()->after('mesure');
            });
        }

        DB::table('mitigations')
            ->whereNull('mesure_hash')
            ->select('id', 'mesure')
            ->orderBy('id')
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    $hash = hash('sha256', mb_strtolower(trim((string) $row->mesure)));
                    DB::table('mitigations')
                        ->where('id', $row->id)
                        ->update(['mesure_hash' => $hash]);
                }
            }, 'id');

        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'mysql') {
            try {
                DB::statement('ALTER TABLE mitigations DROP INDEX mitigations_unique');
            } catch (\Throwable $e) {
                // Certains moteurs refusent le drop si l’index est requis par une contrainte.
            }
        } else {
            try {
                Schema::table('mitigations', function (Blueprint $table) {
                    $table->dropUnique('mitigations_unique');
                });
            } catch (\Throwable $e) {
                // Tolère l’absence de l’index ou un drop non autorisé.
            }
        }

        Schema::table('mitigations', function (Blueprint $table) {
            $table->unique(['risque_id', 'mesure_hash'], 'mitigations_hash_unique');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('mitigations')) {
            return;
        }

        Schema::table('mitigations', function (Blueprint $table) {
            $table->dropUnique('mitigations_hash_unique');
        });

        try {
            Schema::table('mitigations', function (Blueprint $table) {
                $table->unique(['risque_id', 'mesure'], 'mitigations_unique');
            });
        } catch (\Throwable $e) {
            // Laisse l’index existant si la recréation échoue.
        }

        Schema::table('mitigations', function (Blueprint $table) {
            $table->dropColumn('mesure_hash');
        });
    }
};
