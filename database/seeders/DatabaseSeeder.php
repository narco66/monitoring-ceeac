<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RbacSeeder::class);
        $this->call(StructureSeeder::class);
        $this->call(AnneePapSeeder::class);
        if (app()->environment(['local', 'testing'])) {
            $this->call(PapDemoSeeder::class);
            $this->call(UsersTestSeeder::class);

            User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin-factory@ceeac.int',
            ])->assignRole('Admin');
        }
    }
}
