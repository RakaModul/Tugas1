<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use App\Models\Dokumen;
use App\Models\Prodi;
use Illuminate\Http\Request;

class PMBController extends Controller
{
    public function index()
    {
        $data = CalonMahasiswa::with('prodi')->latest()->get();
        return view('pmb.index', compact('data'));
    }

    public function create()
    {
        return view('pmb.create', ['prodi' => Prodi::all()]);
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'nama' => 'required', 'nisn' => 'required', 'prodi_id' => 'required|exists:prodi,id',
            'penghasilan_ortu' => 'required|numeric', 'tagihan_listrik' => 'required|numeric',
            'tanggungan_anak' => 'required|numeric', 'kondisi_ortu' => 'required|numeric',
        ]);
        $payload['created_by'] = auth()->id();
        $payload['status_pengajuan'] = 'draft';

        $calon = CalonMahasiswa::create($payload);

        foreach (['surat_rekomendasi','rapor','piagam','kk','foto_rumah','sktm','tagihan_listrik_doc','surat_penghasilan'] as $field) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store("dokumen/{$calon->id}", 'public');
                Dokumen::create(['calon_id' => $calon->id, 'jenis' => $field, 'file_path' => $path, 'is_valid' => false]);
            }
        }

        return redirect()->route('pmb.calon.index')->with('ok', 'Data tersimpan');
    }

    public function submit(CalonMahasiswa $calon)
    {
        $calon->update(['status_pengajuan' => 'dikirim_lkm']);
        return back()->with('ok', 'Data dikirim ke LKM.');
    }
}
