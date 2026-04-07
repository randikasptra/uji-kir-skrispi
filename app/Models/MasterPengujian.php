<?php
// app/Models/MasterPengujian.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterPengujian extends Model
{
    protected $table = 'master_pengujians';

    protected $fillable = [
        'nama_pengujian',
        'batas_minimum',
        'satuan',
        'keterangan',
    ];

    public function hasilPengujians()
    {
        return $this->hasMany(HasilPengujian::class, 'pengujian_id');
    }
}