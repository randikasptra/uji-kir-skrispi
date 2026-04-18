<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterPengujianSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            // ✅ KACA FILM
            [
                'nama_pengujian' => 'Kaca Film',
                'parameter_detail' => 'Samping',
                'batas_minimum' => 60,
                'batas_maksimum' => null,
                'satuan' => '%',
            ],
            [
                'nama_pengujian' => 'Kaca Film',
                'parameter_detail' => 'Depan & Belakang',
                'batas_minimum' => 70,
                'batas_maksimum' => null,
                'satuan' => '%',
            ],

            // ✅ KLAKSON
            [
                'nama_pengujian' => 'Klakson',
                'parameter_detail' => null,
                'batas_minimum' => 83,
                'batas_maksimum' => 118,
                'satuan' => 'dB',
            ],

            // ✅ KEDALAMAN BAN
            [
                'nama_pengujian' => 'Kedalaman Ban',
                'parameter_detail' => 'TWI',
                'batas_minimum' => 1,
                'batas_maksimum' => null,
                'satuan' => 'mm',
            ],

            // ✅ EMISI DIESEL
            [
                'nama_pengujian' => 'Emisi',
                'parameter_detail' => 'Opasitas',
                'batas_minimum' => null,
                'batas_maksimum' => 65,
                'satuan' => '%',
                'bahan_bakar' => 'diesel',
                'tahun_sampai' => 2009,
            ],
            [
                'nama_pengujian' => 'Emisi',
                'parameter_detail' => 'Opasitas',
                'batas_minimum' => null,
                'batas_maksimum' => 40,
                'satuan' => '%',
                'bahan_bakar' => 'diesel',
                'tahun_dari' => 2010,
                'tahun_sampai' => 2021,
            ],
            [
                'nama_pengujian' => 'Emisi',
                'parameter_detail' => 'Opasitas',
                'batas_minimum' => null,
                'batas_maksimum' => 30,
                'satuan' => '%',
                'bahan_bakar' => 'diesel',
                'tahun_dari' => 2022,
            ],

            // ✅ KINSUP
            [
                'nama_pengujian' => 'Kinsup Roda Depan',
                'parameter_detail' => null,
                'batas_minimum' => -5,
                'batas_maksimum' => 5,
                'satuan' => 'mm/m',
            ],

            // ✅ REM UTAMA
            [
                'nama_pengujian' => 'Rem Utama',
                'parameter_detail' => null,
                'batas_minimum' => 60,
                'batas_maksimum' => null,
                'satuan' => '%',
                'kategori_kendaraan' => 'penumpang',
                'keterangan' => 'F < 500N',
            ],
            [
                'nama_pengujian' => 'Rem Utama',
                'parameter_detail' => null,
                'batas_minimum' => 60,
                'batas_maksimum' => null,
                'satuan' => '%',
                'kategori_kendaraan' => 'barang/bus',
                'keterangan' => 'F < 700N',
            ],

            // ✅ REM PARKIR
            [
                'nama_pengujian' => 'Rem Parkir',
                'parameter_detail' => null,
                'batas_minimum' => 16,
                'batas_maksimum' => null,
                'satuan' => '%',
                'kategori_kendaraan' => 'penumpang',
                'keterangan' => 'F < 400N',
            ],
            [
                'nama_pengujian' => 'Rem Parkir',
                'parameter_detail' => null,
                'batas_minimum' => 12,
                'batas_maksimum' => null,
                'satuan' => '%',
                'kategori_kendaraan' => 'barang/bus',
                'keterangan' => 'F < 500N',
            ],

            // ✅ SPEEDOMETER
            [
                'nama_pengujian' => 'Speedometer',
                'parameter_detail' => null,
                'batas_minimum' => -10,
                'batas_maksimum' => 15,
                'satuan' => '%',
            ],

            // ✅ SUDUT
            [
                'nama_pengujian' => 'Sudut Datang & Pergi',
                'parameter_detail' => null,
                'batas_minimum' => 8,
                'batas_maksimum' => null,
                'satuan' => 'derajat',
            ],
        ];

        foreach ($data as $item) {
            DB::table('master_pengujians')->insert(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}