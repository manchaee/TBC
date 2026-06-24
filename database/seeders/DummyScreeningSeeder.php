<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataPasien;
use App\Models\GejalaTuberkulosis;
use App\Models\HasilSkrining;
use Carbon\Carbon;

class DummyScreeningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hubungkan ke data dummy dengan tanggal yang terdistribusi:
        // - Kelompok 1: 1 minggu terakhir (0 - 7 hari yang lalu)
        // - Kelompok 2: 2 minggu terakhir (8 - 14 hari yang lalu)
        // - Kelompok 3: Lebih dari 2 minggu yang lalu (15 - 30 hari yang lalu)

        $data = [
            // ── KELOMPOK 1: Dalam 1 Minggu Terakhir ──────────────────
            [
                'nama' => 'Budi Santoso', 'nik' => '3509120101900001', 'umur' => 36, 'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Mastrip No. 12, Sumbersari, Jember', 'tanggal_lahir' => '1990-01-01',
                'no_hp' => '081234567890', 'hari_lalu' => 2,
                'gejala' => [1, 1, 1, 1, 1, 0, 1, 1], // Positif TBC
            ],
            [
                'nama' => 'Siti Aminah', 'nik' => '3509124505950002', 'umur' => 31, 'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Karimata No. 45, Sumbersari, Jember', 'tanggal_lahir' => '1995-05-05',
                'no_hp' => '082345678901', 'hari_lalu' => 4,
                'gejala' => [0, 0, 0, 0, 0, 0, 1, 0], // Non TBC
            ],
            [
                'nama' => 'Ahmad Fauzi', 'nik' => '3509121010880003', 'umur' => 38, 'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Jawa No. 8, Sumbersari, Jember', 'tanggal_lahir' => '1988-10-10',
                'no_hp' => '083456789012', 'hari_lalu' => 6,
                'gejala' => [1, 1, 0, 1, 0, 1, 0, 0], // Positif TBC
            ],
            [
                'nama' => 'Dewi Lestari', 'nik' => '3509126012020004', 'umur' => 24, 'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Kalimantan No. 22, Jember', 'tanggal_lahir' => '2002-12-20',
                'no_hp' => '084567890123', 'hari_lalu' => 0, // Hari ini
                'gejala' => [0, 0, 0, 1, 0, 0, 0, 0], // Non TBC
            ],

            // ── KELOMPOK 2: Antara 1 Minggu s/d 2 Minggu Lalu ──────────
            [
                'nama' => 'Eko Prasetyo', 'nik' => '3509121508820005', 'umur' => 44, 'jenis_kelamin' => 'L',
                'alamat' => 'Desa Jelbuk RT 02 RW 01, Jelbuk, Jember', 'tanggal_lahir' => '1982-08-15',
                'no_hp' => '085678901234', 'hari_lalu' => 9,
                'gejala' => [1, 1, 1, 1, 1, 1, 1, 1], // Positif TBC
            ],
            [
                'nama' => 'Rina Wijaya', 'nik' => '3509125204910006', 'umur' => 35, 'jenis_kelamin' => 'P',
                'alamat' => 'Perum Kaliwates Indah A-5, Jember', 'tanggal_lahir' => '1991-04-12',
                'no_hp' => '086789012345', 'hari_lalu' => 11,
                'gejala' => [0, 1, 0, 0, 0, 1, 1, 0], // Non TBC
            ],
            [
                'nama' => 'Hendra Wijaya', 'nik' => '3509122003780007', 'umur' => 48, 'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Gajah Mada No. 104, Kaliwates, Jember', 'tanggal_lahir' => '1978-03-20',
                'no_hp' => '087890123456', 'hari_lalu' => 13,
                'gejala' => [1, 1, 0, 1, 1, 1, 1, 1], // Positif TBC
            ],

            // ── KELOMPOK 3: Lebih dari 2 Minggu Lalu (15-30 Hari Lalu) ────
            [
                'nama' => 'Sri Wahyuni', 'nik' => '3509124107700008', 'umur' => 56, 'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Hayam Wuruk No. 89, Jember', 'tanggal_lahir' => '1970-07-01',
                'no_hp' => '088901234567', 'hari_lalu' => 18,
                'gejala' => [1, 1, 1, 0, 1, 0, 0, 1], // Positif TBC
            ],
            [
                'nama' => 'Bambang Utomo', 'nik' => '3509120512650009', 'umur' => 61, 'jenis_kelamin' => 'L',
                'alamat' => 'Desa Sukowono RT 05 RW 02, Sukowono, Jember', 'tanggal_lahir' => '1965-12-05',
                'no_hp' => '089012345678', 'hari_lalu' => 22,
                'gejala' => [0, 0, 0, 0, 0, 0, 0, 0], // Non TBC
            ],
            [
                'nama' => 'Siti Rahma', 'nik' => '3509126509930010', 'umur' => 33, 'jenis_kelamin' => 'P',
                'alamat' => 'Jl. Danau Toba No. 17, Sumbersari, Jember', 'tanggal_lahir' => '1993-09-25',
                'no_hp' => '089123456789', 'hari_lalu' => 28,
                'gejala' => [0, 0, 1, 0, 1, 0, 1, 0], // Non TBC
            ]
        ];

        foreach ($data as $item) {
            $date = Carbon::now()->subDays($item['hari_lalu']);

            // 1. Simpan Pasien (gunakan updateOrCreate untuk mencegah tabrakan NIK)
            $pasien = DataPasien::updateOrCreate(
                ['nik' => $item['nik']],
                [
                    'nama'          => $item['nama'],
                    'umur'          => $item['umur'],
                    'jenis_kelamin' => $item['jenis_kelamin'],
                    'alamat'        => $item['alamat'],
                    'tanggal_lahir' => $item['tanggal_lahir'],
                    'no_hp'         => $item['no_hp'],
                ]
            );

            // Set timestamps manual pada pasien
            $pasien->created_at = $date;
            $pasien->updated_at = $date;
            $pasien->save(['timestamps' => false]);

            // 2. Simpan Gejala
            $gejala = new GejalaTuberkulosis([
                'pasien_id'                   => $pasien->pasien_id,
                'batuk_gt_2_minggu'           => $item['gejala'][0],
                'batuk_berdahak_dan_berdarah' => $item['gejala'][1],
                'nafsu_makan_menurun'         => $item['gejala'][2],
                'berat_badan_menurun'         => $item['gejala'][3],
                'malaise'                     => $item['gejala'][4],
                'berkeringat_pada_malam_hari' => $item['gejala'][5],
                'demam'                       => $item['gejala'][6],
                'sesak_nafas'                 => $item['gejala'][7],
            ]);

            $gejala->created_at = $date;
            $gejala->updated_at = $date;
            $gejala->save(['timestamps' => false]);

            // 3. Simpan Hasil Skrining
            // Hitung diagnosis sederhana (atau tetapkan manual)
            $totalSymptom = array_sum($item['gejala']);
            $diagnosis = $totalSymptom >= 4 ? 'Tuberkulosis' : 'Non Tuberkulosis';

            $hasil = new HasilSkrining([
                'gejala_id' => $gejala->gejala_id,
                'result'    => $diagnosis,
            ]);

            $hasil->created_at = $date;
            $hasil->updated_at = $date;
            $hasil->save(['timestamps' => false]);
        }
    }
}
