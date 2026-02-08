<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $fillable = ['calon_id', 'jenis', 'file_path', 'is_valid'];
}
