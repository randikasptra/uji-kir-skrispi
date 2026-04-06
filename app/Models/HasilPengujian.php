<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPengujian extends Model
{
    //
    protected $fillable = [
        'pendaftaran_id',
        'pengujian_id',
        'nilai',
        'keterangan',
        'status'
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function pengujian()
    {
        return $this->belongsTo(Pengujian::class);
    }
}
