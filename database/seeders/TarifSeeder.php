<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tarif')->insert([
            [
                'daya' => '900 VA',
                'tarifperkwh' => 1352.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'daya' => '1300 VA',
                'tarifperkwh' => 1444.70,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'daya' => '2200 VA',
                'tarifperkwh' => 1444.70,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
