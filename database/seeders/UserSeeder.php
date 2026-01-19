<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('user')->insert([
            'username'   => 'admin',
            'password'   => Hash::make('admin123'),
            'nama_admin' => 'Administrator',
            'id_level'   => 1, // ADMIN
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
