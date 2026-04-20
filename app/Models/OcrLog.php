<?php
// app/Models/OcrLog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OcrLog extends Model
{
    use HasFactory;
    
    protected $table = 'ocr_logs';
    
    protected $fillable = [
        'kendaraan_id',
        'no_plat_terbaca',
        'gambar',
        'hasil_teks',
        'confidence',
        'status'
    ];
    
    protected $casts = [
        'confidence' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }
}