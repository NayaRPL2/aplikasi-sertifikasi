<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Peserta;

class SkemaSertifikasi extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'deskripsi',
    ];

    public function peserta()
    {
        return $this->hasMany(Peserta::class);
    }
}
