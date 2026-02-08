<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Matematika', 'kuota' => 10],
            ['nama' => 'Pendidikan Bahasa dan Sastra Indonesia', 'kuota' => 10],
            ['nama' => 'Pendidikan Bahasa Inggris', 'kuota' => 5],
            ['nama' => 'Pendidikan Biologi', 'kuota' => 7],
            ['nama' => 'Pendidikan Ekonomi BKK Akuntansi', 'kuota' => 13],
            ['nama' => 'Pendidikan Ekonomi BKK Ekonomi', 'kuota' => 13],
            ['nama' => 'Pendidikan Fisika', 'kuota' => 15],
            ['nama' => 'Pendidikan Kimia', 'kuota' => 14],
            ['nama' => 'Pendidikan Matematika', 'kuota' => 8],
            ['nama' => 'Pendidikan Sejarah', 'kuota' => 10],
            ['nama' => 'Sastra Indonesia', 'kuota' => 10],
            ['nama' => 'Sejarah', 'kuota' => 11],
            ['nama' => 'Teknik Elektro', 'kuota' => 7],
            ['nama' => 'Teknologi Rekayasa Mekatronika', 'kuota' => 12],
        ];

        foreach ($data as $d) {
            Prodi::updateOrCreate(['nama' => $d['nama']], $d);
        }
    }
}
