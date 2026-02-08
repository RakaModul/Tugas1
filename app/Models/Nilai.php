<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $fillable = ['calon_id', 'kriteria_id', 'nilai_asli', 'skor'];
}
