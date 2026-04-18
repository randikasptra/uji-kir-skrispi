<?php
// App\Models\HasilAkhir.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilAkhir extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'kendaraan_id',
        'operator_id',
        'tanggal_uji',
        'hasil',
        'catatan',
    ];

    protected $casts = [
        'tanggal_uji' => 'datetime',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }
}
