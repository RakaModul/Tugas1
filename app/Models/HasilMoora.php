<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilMoora extends Model
{
    protected $table = 'hasil_moora';

    protected $fillable = ['calon_id', 'prodi_id', 'nilai_yi', 'ranking', 'status_kirim'];

    public function calonMahasiswa()
    {
        return $this->belongsTo(CalonMahasiswa::class, 'calon_id');
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }
}
