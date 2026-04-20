<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPengujian extends Model
{
    protected $table = 'master_pengujians';

    protected $fillable = [
        'kategori',
        'nama_pengujian',
        'parameter_detail',
        'batas_minimum',
        'batas_maksimum',
        'satuan',
        'kategori_kendaraan',
        'bahan_bakar',
        'tahun_dari',
        'tahun_sampai',
        'keterangan',
        'urutan',
    ];

    public function hasilPengujians()
    {
        return $this->hasMany(HasilPengujian::class);
    }
}
