<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \DB::table('mahasiswa')->insert([
            [
                'nim' => '22010101',
                'nama' => 'Arias Tianzu',
                'id_prodi' => 'TI',
                'status_aktif' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
