<?php

namespace App\Services;

use App\Models\CalonMahasiswa;
use App\Models\HasilMoora;
use App\Models\Kriteria;
use App\Models\Nilai;
use App\Models\SubKriteria;

class MooraService
{
    public function run(int $prodiId): void
    {
        $calon = CalonMahasiswa::where('prodi_id', $prodiId)->where('status_pengajuan', 'terverifikasi')->get();
        $kriteria = Kriteria::all();

        $matrix = [];
        foreach ($calon as $c) {
            foreach ($kriteria as $k) {
                $nilaiAsli = match ($k->kode) {
                    'C1' => $c->kondisi_ortu,
                    'C2' => $c->penghasilan_ortu,
                    'C3' => $c->tagihan_listrik,
                    default => $c->tanggungan_anak,
                };

                $sub = SubKriteria::where('kriteria_id', $k->id)
                    ->where('min_value', '<=', $nilaiAsli)
                    ->where('max_value', '>=', $nilaiAsli)
                    ->first();
                $skor = $sub?->skor ?? 0;

                Nilai::updateOrCreate(
                    ['calon_id' => $c->id, 'kriteria_id' => $k->id],
                    ['nilai_asli' => $nilaiAsli, 'skor' => $skor]
                );

                $matrix[$c->id][$k->id] = $skor;
            }
        }

        $pembagi = [];
        foreach ($kriteria as $k) {
            $sumKuadrat = 0;
            foreach ($calon as $c) {
                $sumKuadrat += ($matrix[$c->id][$k->id] ?? 0) ** 2;
            }
            $pembagi[$k->id] = sqrt($sumKuadrat) ?: 1;
        }

        $hasilYi = [];
        foreach ($calon as $c) {
            $benefit = 0;
            $cost = 0;
            foreach ($kriteria as $k) {
                $normal = ($matrix[$c->id][$k->id] ?? 0) / $pembagi[$k->id];
                $terbobot = $normal * $k->bobot;
                if ($k->tipe === 'benefit') {
                    $benefit += $terbobot;
                } else {
                    $cost += $terbobot;
                }
            }
            $hasilYi[$c->id] = $benefit - $cost;
        }

        arsort($hasilYi);
        $rank = 1;
        foreach ($hasilYi as $calonId => $yi) {
            HasilMoora::updateOrCreate(
                ['calon_id' => $calonId],
                ['prodi_id' => $prodiId, 'nilai_yi' => $yi, 'ranking' => $rank++, 'status_kirim' => 'terkirim']
            );
        }
    }
}
