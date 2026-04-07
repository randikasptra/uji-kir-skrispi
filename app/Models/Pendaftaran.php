<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pendaftaran extends Model
{
    protected $table = 'pendaftarans';
    
    protected $fillable = [
        'kendaraan_id',
        'tanggal_uji',
        'status'
    ];

    protected $casts = [
        'tanggal_uji' => 'date:Y-m-d',
    ];

    // Accessor untuk format tanggal
    public function getTanggalUjiFormattedAttribute()
    {
        return $this->tanggal_uji ? Carbon::parse($this->tanggal_uji)->format('d/m/Y') : '-';
    }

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