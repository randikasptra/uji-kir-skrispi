<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pendaftaran extends Model
{
    protected $table = 'pendaftarans';

    protected $fillable = [
        'kendaraan_id',
        'tanggal_daftar',
        'jadwal_uji',
        'jalur',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date:Y-m-d',
        'jadwal_uji'     => 'date:Y-m-d',
    ];

    public function getTanggalDaftarFormattedAttribute(): string
    {
        return $this->tanggal_daftar
            ? Carbon::parse($this->tanggal_daftar)->format('d/m/Y')
            : '-';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'menunggu'    => 'Menunggu Review',
            'disetujui'   => 'Disetujui',
            'ditolak'     => 'Ditolak',
            'proses'      => 'Sedang Diuji',
            'lulus'       => 'Lulus',
            'tidak_lulus' => 'Tidak Lulus',
            default       => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'menunggu'    => 'yellow',
            'disetujui'   => 'emerald',
            'ditolak'     => 'red',
            'proses'      => 'blue',
            'lulus'       => 'green',
            'tidak_lulus' => 'red',
            default       => 'gray',
        };
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function getUserAttribute()
    {
        return $this->kendaraan?->user;
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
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