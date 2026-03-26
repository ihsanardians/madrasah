<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 5; $i++) { // Membuat 5 data guru
            DB::table('guru')->insert([
                'nama' => $faker->name . ' S.Pd',
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'tempat_lahir' => $faker->city,
                'tgl_lahir' => $faker->date('Y-m-d', '1995-12-31'),
                'alamat' => $faker->streetAddress,
                'desa' => 'Desa ' . $faker->lastName,
                'kecamatan' => 'Kec. ' . $faker->citySuffix,
                'kabupaten' => $faker->city,
                'pendidikan' => $faker->randomElement(['S1 Pendidikan Agama Islam', 'S1 PGMI', 'S1 Bahasa Arab', 'S1 Matematika']),
                'no_hp' => $faker->phoneNumber,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}