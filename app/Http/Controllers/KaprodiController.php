<?php

namespace App\Http\Controllers;

use App\Models\HasilMoora;
use App\Models\Keputusan;

class KaprodiController extends Controller
{
    public function ranking()
    {
        $prodiId = auth()->user()->prodi_id;
        $rows = HasilMoora::with(['calonMahasiswa', 'prodi'])
            ->where('prodi_id', $prodiId)
            ->orderBy('ranking')
            ->get();
        $diterima = Keputusan::where('prodi_id', $prodiId)->where('status', 'diterima')->count();
        $kuota = auth()->user()->prodi?->kuota ?? 0;
        return view('kaprodi.ranking', compact('rows', 'diterima', 'kuota'));
    }

    public function tetapkan(HasilMoora $hasil)
    {
        $prodiId = auth()->user()->prodi_id;
        $kuota = auth()->user()->prodi->kuota;
        $diterima = Keputusan::where('prodi_id', $prodiId)->where('status', 'diterima')->count();

        if ($diterima >= $kuota) {
            return back()->withErrors(['kuota' => 'Kuota beasiswa sudah penuh.']);
        }

        Keputusan::updateOrCreate(
            ['hasil_id' => $hasil->id],
            ['prodi_id' => $prodiId, 'ditetapkan_oleh' => auth()->id(), 'status' => 'diterima']
        );

        return back()->with('ok', 'Penerima beasiswa ditetapkan.');
    }
}
