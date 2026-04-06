<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    //
    protected $fillable = [
        'kendaraan_id',
        'tanggal_daftar'
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function hasilPengujians()
    {
        return $this->hasMany(HasilPengujian::class);
    }

    public function hasilAkhir()
    {
        return $this->hasOne(HasilAkhir::class);
    }
}
