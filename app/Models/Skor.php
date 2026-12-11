<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skor extends Model
{
    protected $table = 'skor';

    protected $fillable = ['nama_pemain', 'jumlah_benar', 'jawaban', 'skor', 'ending'];

    protected $casts = [
        'jawaban' => 'array',
    ];
}