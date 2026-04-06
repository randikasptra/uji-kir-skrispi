<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengujian extends Model
{
    //
    protected $fillable = ['nama_pengujian'];

    public function hasilPengujians()
    {
        return $this->hasMany(HasilPengujian::class);
    }
}
