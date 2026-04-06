<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcrLog extends Model
{
    //
    protected $fillable = [
        'kendaraan_id',
        'gambar',
        'hasil_teks'
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }
}
