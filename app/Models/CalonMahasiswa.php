<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonMahasiswa extends Model
{
    protected $table = 'calon_mahasiswa';

    protected $fillable = [
        'nama', 'nisn', 'prodi_id', 'penghasilan_ortu', 'tagihan_listrik',
        'tanggungan_anak', 'kondisi_ortu', 'status_pengajuan', 'created_by',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'calon_id');
    }
}
