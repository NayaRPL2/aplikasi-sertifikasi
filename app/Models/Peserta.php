<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SkemaSertifikasi;

class Peserta extends Model
{
    protected $table = 'pesertas';

    protected $fillable = [
        'nama',
        'nik',
        'email',
        'no_hp',
        'skema_sertifikasi_id',
    ];

    public function skemaSertifikasi()
    {
        return $this->belongsTo(
            SkemaSertifikasi::class,
            'skema_sertifikasi_id'
        );
    }
}