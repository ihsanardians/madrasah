<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $pengaturan = [
            ['kunci' => 'nama_madrasah', 'nilai' => 'MI Al-Hidayah'],
            ['kunci' => 'deskripsi_singkat', 'nilai' => 'Membangun generasi cerdas, berakhlak mulia, dan berwawasan luas.'],
            ['kunci' => 'kontak_wa', 'nilai' => '081234567890'],
            ['kunci' => 'alamat_lengkap', 'nilai' => 'Jl. Pendidikan No. 1, Kecamatan Makmur, Kabupaten Sejahtera'],
        ];

        foreach ($pengaturan as $item) {
            DB::table('pengaturan')->insert([
                'kunci' => $item['kunci'],
                'nilai' => $item['nilai'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}