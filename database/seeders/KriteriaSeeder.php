<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['kode' => 'C1', 'nama' => 'Kondisi Orang Tua', 'bobot' => 0.25, 'tipe' => 'benefit'],
            ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 0.30, 'tipe' => 'cost'],
            ['kode' => 'C3', 'nama' => 'Tagihan Listrik', 'bobot' => 0.20, 'tipe' => 'cost'],
            ['kode' => 'C4', 'nama' => 'Tanggungan Anak', 'bobot' => 0.25, 'tipe' => 'benefit'],
        ];

        foreach ($items as $item) {
            Kriteria::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
