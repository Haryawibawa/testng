<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil semua ID dari tabel relasi
        $univIds = DB::table('universitas')->pluck('id_univ')->toArray();
        $fakultasIds = DB::table('fakultas')->pluck('id_fakultas')->toArray();
        $jurusanIds = DB::table('jurusan')->pluck('id_jurusan')->toArray();
        $spvIds = DB::table('supervisi')->pluck('id_spv')->toArray(); // Pastikan nama tabel sesuai

        foreach (range(1, 50) as $i) {
            Mahasiswa::create([
                'nim' => 'NIM' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'namamhs' => $faker->name,
                'alamatmhs' => $faker->address,
                'emailmhs' => $faker->unique()->safeEmail,
                'nohpmhs' => $faker->numerify('08##########'), // max 13 digit misalnya
                'jeniskelamin' => $faker->randomElement(['L', 'P']),
                'agama' => $faker->randomElement(['Islam', 'Kristen', 'Hindu', 'Budha']),
                'tempatlahirmhs' => $faker->city,
                'tanggallahirmhs' => $faker->date(),
                'posisi' => $faker->jobTitle,
                'id_univ' => $faker->randomElement($univIds),
                'id_fakultas' => $faker->randomElement($fakultasIds),
                'id_jurusan' => $faker->randomElement($jurusanIds),
                'id_spv' => $faker->randomElement($spvIds),
                'foto' => 'default.jpg', // atau bisa generate url gambar dari faker
                'status' => $faker->randomElement([0, 1]),
            ]);
        }
    }
}
