<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanaman extends Model
{
    protected $table = 'tanaman';

    protected $fillable = ['nama', 'nama_latin', 'deskripsi', 'manfaat', 'halaman'];
}