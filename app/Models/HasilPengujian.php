<?php
// App\Models\HasilPengujian.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPengujian extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'master_pengujian_id',
        'nilai',
        'keterangan',
        'status',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function masterPengujian()
    {
        return $this->belongsTo(MasterPengujian::class);
    }
}
