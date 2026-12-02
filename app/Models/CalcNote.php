<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalcNote extends Model
{
    protected $table = 'calc_notes';

    protected $fillable = ['label', 'expression', 'result', 'note'];

    protected $casts = [];
}
