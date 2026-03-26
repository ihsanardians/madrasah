<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class MuridSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 15; $i++) { // Membuat 15 data murid
            DB::table('murid')->insert([
                'no_induk' => $faker->unique()->numerify('10###'),
                'nama' => $faker->name,
                'NIK' => $faker->unique()->numerify('351##########'),
                'tempat_lahir' => $faker->city,
                'tgl_lahir' => $faker->date('Y-m-d', '2015-12-31'),
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'nama_ayah' => $faker->name('male'),
                'nama_ibu' => $faker->name('female'),
                'alamat' => $faker->streetAddress,
                'desa' => 'Desa ' . $faker->lastName,
                'kecamatan' => 'Kec. ' . $faker->citySuffix,
                'kabupaten' => $faker->city,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}