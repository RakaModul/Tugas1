<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keputusan extends Model
{
    protected $fillable = ['hasil_id', 'prodi_id', 'ditetapkan_oleh', 'status'];
}
