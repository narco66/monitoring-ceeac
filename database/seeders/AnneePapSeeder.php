<?php

namespace Database\Seeders;

use App\Models\AnneePap;
use Illuminate\Database\Seeder;

class AnneePapSeeder extends Seeder
{
    public function run(): void
    {
        AnneePap::firstOrCreate(
            ['annee' => 2026],
            [
                'date_debut' => '2026-01-01',
                'date_fin' => '2026-12-31',
                'statut' => 'OUVERTE',
            ]
        );
    }
}
