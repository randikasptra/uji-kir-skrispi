<?php
// database/seeders/MasterPengujianSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterPengujianSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_pengujian' => 'Kaca Film',
                'batas_minimum'  => 60,
                'satuan'         => '%',
                'keterangan'     => 'Bagian samping min 60%, depan & belakang min 70%',
            ],
            [
                'nama_pengujian' => 'Kebisingan Suara Klakson & Knalpot',
                'batas_minimum'  => 88,
                'satuan'         => 'dB',
                'keterangan'     => 'Minimal 88dB, maksimal 118dB, diukur jarak 2m',
            ],
            [
                'nama_pengujian' => 'Kedalaman Alur Ban',
                'batas_minimum'  => 1,
                'satuan'         => 'mm',
                'keterangan'     => 'Minimal 1mm, diukur pada titik TWI',
            ],
            [
                'nama_pengujian' => 'Emisi Gas Buang',
                'batas_minimum'  => null,
                'satuan'         => '%',
                'keterangan'     => 'Diesel: maks 65% (< 2010), 40% (2010-2021), 30% (>2021)',
            ],
            [
                'nama_pengujian' => 'Kincup Roda Depan (Side Slip)',
                'batas_minimum'  => -5,
                'satuan'         => 'mm/m',
                'keterangan'     => 'Toleransi -5mm/m kiri s/d +5mm/m kanan, kecepatan 5 km/jam',
            ],
            [
                'nama_pengujian' => 'Efisiensi Rem Utama',
                'batas_minimum'  => 60,
                'satuan'         => '%',
                'keterangan'     => 'Mobil penumpang min 60% F<500N, mobil barang/bus min 60% F<700N',
            ],
            [
                'nama_pengujian' => 'Efisiensi Rem Parkir',
                'batas_minimum'  => 16,
                'satuan'         => '%',
                'keterangan'     => 'Mobil penumpang min 16% F<400N, mobil barang/bus min 12% F<500N',
            ],
            [
                'nama_pengujian' => 'Kesesuaian Penunjuk Kecepatan (Speedometer)',
                'batas_minimum'  => -10,
                'satuan'         => '%',
                'keterangan'     => 'Toleransi -10% s/d +15%, diukur pada kecepatan 40 km/jam',
            ],
            [
                'nama_pengujian' => 'Sudut Datang dan Pergi (Lampu)',
                'batas_minimum'  => 8,
                'satuan'         => '°',
                'keterangan'     => 'Minimal 8 derajat',
            ],
        ];

        foreach ($items as $item) {
            DB::table('master_pengujians')->insert(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}