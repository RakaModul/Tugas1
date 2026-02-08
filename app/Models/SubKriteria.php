<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
    protected $table = 'sub_kriteria';

    protected $fillable = ['kriteria_id', 'label', 'min_value', 'max_value', 'skor'];
}
