<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $fillable = [
        'user_id',
        'no_plat',
        'nama_pemilik',
        'merk',
        'jenis',
        'bahan_bakar',
        'tahun'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function ocrLogs()
    {
        return $this->hasMany(OcrLog::class);
    }
}
