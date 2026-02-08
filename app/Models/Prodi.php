<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = ['nama', 'kuota'];

    public function calonMahasiswa()
    {
        return $this->hasMany(CalonMahasiswa::class);
    }
}
