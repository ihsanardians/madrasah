<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat akun Admin
        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@madrasah.com',
            'password' => Hash::make('password123'), // Password untuk login
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 2. Panggil seeder lainnya
        $this->call([
            GuruSeeder::class,
            MuridSeeder::class,
            PengaturanSeeder::class,
        ]);
    }
}