<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $table = 'documents';

    protected $fillable = [
        'pendaftaran_id',
        'document_type',
        'file_path',
    ];

    public function getLabelAttribute(): string
    {
        return match($this->document_type) {
            'ktp'            => 'KTP',
            'stnk'           => 'STNK',
            'srut'           => 'SRUT',
            'kartu_uji'      => 'Kartu Uji',
            'sertifikat_uji' => 'Sertifikat Uji',
            default          => strtoupper($this->document_type),
        };
    }

    public function getIconAttribute(): string
    {
        return match($this->document_type) {
            'ktp'            => 'fa-id-card',
            'stnk'           => 'fa-file-alt',
            'srut'           => 'fa-file-contract',
            'kartu_uji'      => 'fa-address-card',
            'sertifikat_uji' => 'fa-certificate',
            default          => 'fa-file',
        };
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}