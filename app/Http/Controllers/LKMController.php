<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Services\MooraService;
use Illuminate\Http\Request;

class LKMController extends Controller
{
    public function verifikasi()
    {
        $calon = CalonMahasiswa::where('status_pengajuan', 'dikirim_lkm')->get();
        return view('lkm.verifikasi', compact('calon'));
    }

    public function updateStatus(CalonMahasiswa $calon, Request $request)
    {
        $calon->update(['status_pengajuan' => $request->boolean('valid') ? 'terverifikasi' : 'revisi']);
        return back();
    }

    public function kriteria()
    {
        return view('lkm.kriteria', ['kriteria' => Kriteria::with('subKriteria')->get()]);
    }

    public function storeSubKriteria(Kriteria $kriteria, Request $request)
    {
        $data = $request->validate([
            'label' => 'required', 'min_value' => 'required|numeric',
            'max_value' => 'required|numeric', 'skor' => 'required|numeric',
        ]);
        $data['kriteria_id'] = $kriteria->id;
        SubKriteria::create($data);
        return back();
    }

    public function runMoora(Request $request, MooraService $mooraService)
    {
        $request->validate(['prodi_id' => 'required|exists:prodi,id']);
        $mooraService->run((int)$request->prodi_id);
        return back()->with('ok', 'Perhitungan MOORA selesai.');
    }
}
