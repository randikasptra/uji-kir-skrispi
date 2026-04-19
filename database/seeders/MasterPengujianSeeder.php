<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterPengujian;

class MasterPengujianSeeder extends Seeder
{
    public function run(): void
    {
        MasterPengujian::truncate();

        $data = [

            // ==================== PRA UJI ====================

            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Pemeriksaan Identitas',
                'parameter_detail' => 'No. rangka, mesin & kesesuaian STNK',
                'keterangan'      => 'Cek kesesuaian nomor rangka dan mesin dengan dokumen STNK',
                'urutan'          => 1,
            ],
            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Pemeriksaan Kelengkapan',
                'parameter_detail' => 'Spion, wiper, lampu, klakson, sabuk pengaman',
                'keterangan'      => 'Periksa kelengkapan wajib kendaraan',
                'urutan'          => 2,
            ],
            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Kondisi Umum',
                'parameter_detail' => 'Tekanan ban & kondisi bodi kendaraan',
                'keterangan'      => 'Pastikan tidak ada kerusakan yang membahayakan',
                'urutan'          => 3,
            ],
            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Fungsi Dasar',
                'parameter_detail' => 'Sistem kemudi, pedal rem & transmisi',
                'keterangan'      => 'Pastikan kendaraan bisa dioperasikan secara normal',
                'urutan'          => 4,
            ],

            // Kaca Film — Tint Tester
            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Kaca Film',
                'parameter_detail' => 'Depan & Belakang',
                'batas_minimum'   => 70,
                'satuan'          => '%',
                'keterangan'      => 'Cahaya masuk minimal 70% untuk kaca depan & belakang',
                'urutan'          => 5,
            ],
            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Kaca Film',
                'parameter_detail' => 'Samping',
                'batas_minimum'   => 40,
                'satuan'          => '%',
                'keterangan'      => 'Cahaya masuk minimal 40% untuk kaca samping',
                'urutan'          => 6,
            ],

            // Klakson — Sound Level Meter
            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Klakson',
                'parameter_detail' => 'Tingkat kebisingan suara',
                'batas_minimum'   => 83,
                'batas_maksimum'  => 118,
                'satuan'          => 'dB(A)',
                'keterangan'      => 'PP No.55 Tahun 2012 Pasal 89: 83–118 dB(A)',
                'urutan'          => 7,
            ],

            // Kedalaman Ban
            [
                'kategori'        => 'Pra Uji',
                'nama_pengujian'  => 'Kedalaman Ban',
                'parameter_detail' => 'TWI (Tread Wear Indicator)',
                'batas_minimum'   => 1,
                'satuan'          => 'mm',
                'keterangan'      => 'Kedalaman alur ban minimal 1 mm',
                'urutan'          => 8,
            ],

            // ==================== UJI TEKNIS ====================

            // Emisi Gas Buang — Gas Analyzer (Bensin)
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'CO (Karbon Monoksida)',
                'batas_maksimum'  => 4,
                'satuan'          => '%',
                'bahan_bakar'     => 'bensin',
                'tahun_sampai'    => 2006,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 4% untuk tahun < 2007',
                'urutan'          => 9,
            ],
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'CO (Karbon Monoksida)',
                'batas_maksimum'  => 1,
                'satuan'          => '%',
                'bahan_bakar'     => 'bensin',
                'tahun_dari'      => 2007,
                'tahun_sampai'    => 2018,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 1% untuk tahun 2007–2018',
                'urutan'          => 10,
            ],
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'CO (Karbon Monoksida)',
                'batas_maksimum'  => 0.5,
                'satuan'          => '%',
                'bahan_bakar'     => 'bensin',
                'tahun_dari'      => 2019,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 0.5% untuk tahun > 2018',
                'urutan'          => 11,
            ],
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'HC (Hidrokarbon)',
                'batas_maksimum'  => 1100,
                'satuan'          => 'ppm',
                'bahan_bakar'     => 'bensin',
                'tahun_sampai'    => 2006,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 1100 ppm untuk tahun < 2007',
                'urutan'          => 12,
            ],
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'HC (Hidrokarbon)',
                'batas_maksimum'  => 200,
                'satuan'          => 'ppm',
                'bahan_bakar'     => 'bensin',
                'tahun_dari'      => 2007,
                'tahun_sampai'    => 2018,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 200 ppm untuk tahun 2007–2018',
                'urutan'          => 13,
            ],
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'HC (Hidrokarbon)',
                'batas_maksimum'  => 150,
                'satuan'          => 'ppm',
                'bahan_bakar'     => 'bensin',
                'tahun_dari'      => 2019,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 150 ppm untuk tahun > 2018',
                'urutan'          => 14,
            ],

            // Emisi Diesel — Smoke Tester
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'Opasitas (Ketebalan Asap)',
                'batas_maksimum'  => 65,
                'satuan'          => '% HSU',
                'bahan_bakar'     => 'diesel',
                'tahun_sampai'    => 2009,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 65% HSU untuk tahun < 2010',
                'urutan'          => 15,
            ],
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'Opasitas (Ketebalan Asap)',
                'batas_maksimum'  => 40,
                'satuan'          => '% HSU',
                'bahan_bakar'     => 'diesel',
                'tahun_dari'      => 2010,
                'tahun_sampai'    => 2021,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 40% HSU untuk tahun 2010–2021',
                'urutan'          => 16,
            ],
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Emisi',
                'parameter_detail' => 'Opasitas (Ketebalan Asap)',
                'batas_maksimum'  => 30,
                'satuan'          => '% HSU',
                'bahan_bakar'     => 'diesel',
                'tahun_dari'      => 2022,
                'keterangan'      => 'PermenLHK No.8 Tahun 2023: maks 30% HSU untuk tahun > 2021',
                'urutan'          => 17,
            ],

            // Pit Inspection
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Pit Inspection',
                'parameter_detail' => 'Pemeriksaan bagian bawah kendaraan',
                'keterangan'      => 'Rangka, suspensi, kemudi, rem, knalpot, oli & transmisi',
                'urutan'          => 18,
            ],

            // Headlamp Tester
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Headlamp Tester',
                'parameter_detail' => 'Intensitas cahaya lampu utama',
                'batas_minimum'   => 12000,
                'satuan'          => 'cd',
                'keterangan'      => 'PP No.55 Tahun 2012: min 12.000 candela, arah kanan maks 0°34\', kiri maks 1°09\'',
                'urutan'          => 19,
            ],

            // Side Slip Tester
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Kincup Roda Depan',
                'parameter_detail' => 'Side Slip Tester',
                'batas_minimum'   => -5,
                'batas_maksimum'  => 5,
                'satuan'          => 'mm/m',
                'keterangan'      => 'PP No.55 Tahun 2012 Pasal 68: ±5 mm/m',
                'urutan'          => 20,
            ],

            // Brake Tester
            [
                'kategori'           => 'Uji Teknis',
                'nama_pengujian'     => 'Rem Utama',
                'parameter_detail'   => 'Efisiensi rem utama',
                'batas_minimum'      => 60,
                'satuan'             => '%',
                'kategori_kendaraan' => 'penumpang',
                'keterangan'         => 'PP No.55 Tahun 2012 Pasal 67: min 60% (F < 500N)',
                'urutan'             => 21,
            ],
            [
                'kategori'           => 'Uji Teknis',
                'nama_pengujian'     => 'Rem Utama',
                'parameter_detail'   => 'Efisiensi rem utama',
                'batas_minimum'      => 60,
                'satuan'             => '%',
                'kategori_kendaraan' => 'barang/bus',
                'keterangan'         => 'PP No.55 Tahun 2012 Pasal 67: min 60% (F < 700N)',
                'urutan'             => 22,
            ],
            [
                'kategori'           => 'Uji Teknis',
                'nama_pengujian'     => 'Rem Parkir',
                'parameter_detail'   => 'Efisiensi rem parkir',
                'batas_minimum'      => 16,
                'satuan'             => '%',
                'kategori_kendaraan' => 'penumpang',
                'keterangan'         => 'PP No.55 Tahun 2012: min 16% (F < 400N)',
                'urutan'             => 23,
            ],
            [
                'kategori'           => 'Uji Teknis',
                'nama_pengujian'     => 'Rem Parkir',
                'parameter_detail'   => 'Efisiensi rem parkir',
                'batas_minimum'      => 12,
                'satuan'             => '%',
                'kategori_kendaraan' => 'barang/bus',
                'keterangan'         => 'PP No.55 Tahun 2012: min 12% (F < 500N)',
                'urutan'             => 24,
            ],

            // Speedometer Tester
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Speedometer',
                'parameter_detail' => 'Kesesuaian alat penunjuk kecepatan',
                'batas_minimum'   => -10,
                'batas_maksimum'  => 15,
                'satuan'          => '%',
                'keterangan'      => 'KM 63 Tahun 1993 Pasal 11: toleransi -10% s/d +15% pada 40 km/jam',
                'urutan'          => 25,
            ],

            // Sudut Datang & Pergi
            [
                'kategori'        => 'Uji Teknis',
                'nama_pengujian'  => 'Sudut Datang & Pergi',
                'parameter_detail' => 'Approach & departure angle',
                'batas_minimum'   => 8,
                'satuan'          => 'derajat',
                'keterangan'      => 'Sudut datang & pergi minimal 8 derajat',
                'urutan'          => 26,
            ],
        ];

        foreach ($data as $item) {
            MasterPengujian::create(array_merge([
                'batas_minimum'      => null,
                'batas_maksimum'     => null,
                'satuan'             => null,
                'kategori_kendaraan' => null,
                'bahan_bakar'        => null,
                'tahun_dari'         => null,
                'tahun_sampai'       => null,
                'keterangan'         => null,
                'parameter_detail'   => null,
            ], $item));
        }

        $this->command->info('Master pengujian berhasil di-seed: ' . count($data) . ' item.');
    }
}
