<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class);
    }

    public function hasilAkhirs()
    {
        return $this->hasMany(HasilAkhir::class, 'operator_id');
    }
}
