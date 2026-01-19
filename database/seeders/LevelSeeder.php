<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('level')->insert([
            [
                'nama_level' => 'Admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_level' => 'Petugas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
