<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPasien;
use App\Models\GejalaTuberkulosis;
use App\Models\HasilSkrining;

class DetectionController extends Controller
{
    /**
     * Show the TBC detection form.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('pages.detection.index');
    }

    /**
     * Process the TBC detection request using Naive Bayes
     * and save the result along with patient identity to data_pasien.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function analyze(Request $request)
    {
        // ── 1. VALIDASI INPUT ─────────────────────────────────────────
        $request->validate([
            // Identitas pasien
            'nama'          => 'required|string|max:255',
            'nik'           => 'required|digits:16',
            'no_hp'         => 'required|string|min:8|max:15',
            'alamat'        => 'required|string',
            'tgl_lahir'     => 'required|date|before:today',
            'umur'          => 'required|integer|min:0|max:120',
            'jenis_kelamin' => 'required|in:L,P',

            // Gejala
            'symptom_1'     => 'required|in:1,0', // Batuk > 2 minggu
            'symptom_2'     => 'required|in:1,0', // Batuk berdahak & berdarah
            'symptom_3'     => 'required|in:1,0', // Nafsu makan menurun
            'symptom_4'     => 'required|in:1,0', // Berat badan menurun
            'symptom_5'     => 'required|in:1,0', // Malaise
            'symptom_6'     => 'required|in:1,0', // Berkeringat malam hari
            'symptom_7'     => 'required|in:1,0', // Demam / meriang
            'symptom_8'     => 'required|in:1,0', // Sesak napas
        ], [
            'nama.required'          => 'Nama lengkap wajib diisi.',
            'nik.required'           => 'NIK wajib diisi.',
            'nik.digits'             => 'NIK harus terdiri dari 16 digit angka.',
            'no_hp.required'         => 'Nomor handphone wajib diisi.',
            'alamat.required'        => 'Alamat wajib diisi.',
            'tgl_lahir.required'     => 'Tanggal lahir wajib diisi.',
            'tgl_lahir.before'       => 'Tanggal lahir tidak valid.',
            'umur.required'          => 'Umur wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'symptom_1.required'     => 'Semua pertanyaan gejala wajib dijawab.',
        ]);

        // ── 2. PRIOR PROBABILITY ──────────────────────────────────────
        // TBC = 70 data | Non TBC = 70 data → prior = 0.5 masing-masing
        $priorTB    = 70 / 140;
        $priorNonTB = 70 / 140;

        // ── 3. PROBABILITAS KONDISIONAL (dari RapidMiner) ─────────────
        // Format: [P(Ya|Class), P(Tidak|Class)]

        $tb = [
            'symptom_1' => [0.946135458, 0.053705179],
            'symptom_2' => [0.374980079, 0.624860557],
            'symptom_3' => [0.196494023, 0.803346613],
            'symptom_4' => [0.571314741, 0.428525896],
            'symptom_5' => [0.125099601, 0.874741035],
            'symptom_6' => [0.285737051, 0.714103585],
            'symptom_7' => [0.214342629, 0.785498007],
            'symptom_8' => [0.482071713, 0.517768924],
        ];

        $nonTb = [
            'symptom_1' => [0.303585657, 0.696254980],
            'symptom_2' => [0.196494023, 0.803346613],
            'symptom_3' => [0.071553784, 0.928286852],
            'symptom_4' => [0.053705179, 0.946135458],
            'symptom_5' => [0.035856573, 0.963984063],
            'symptom_6' => [0.053705179, 0.946135458],
            'symptom_7' => [0.696254980, 0.303585657],
            'symptom_8' => [0.160796812, 0.839043824],
        ];

        // ── 4. PERHITUNGAN NAIVE BAYES ────────────────────────────────
        $probTB    = $priorTB;
        $probNonTB = $priorNonTB;

        foreach ($tb as $symptom => $value) {
            $input = (int) $request->input($symptom);

            if ($input === 1) {
                $probTB    *= $tb[$symptom][0];
                $probNonTB *= $nonTb[$symptom][0];
            } else {
                $probTB    *= $tb[$symptom][1];
                $probNonTB *= $nonTb[$symptom][1];
            }
        }

        // ── 5. NORMALISASI ────────────────────────────────────────────
        $total        = $probTB + $probNonTB;
        $finalTB      = ($probTB / $total) * 100;
        $finalNonTB   = ($probNonTB / $total) * 100;

        // ── 6. HASIL DIAGNOSA ─────────────────────────────────────────
        $diagnosis = $finalTB > $finalNonTB ? 'Tuberkulosis' : 'Non Tuberkulosis';

        // ── 7. SIMPAN KE DATABASE ─────────────────────────────────────
        // Simpan/update data pasien
        $pasien = DataPasien::updateOrCreate(
            ['nik' => $request->nik],
            [
                'nama'          => $request->nama,
                'no_hp'         => $request->no_hp,
                'alamat'        => $request->alamat,
                'tanggal_lahir' => $request->tgl_lahir,
                'umur'          => $request->umur,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]
        );

        // Simpan gejala
        $gejala = GejalaTuberkulosis::create([
            'pasien_id'                   => $pasien->pasien_id,
            'batuk_gt_2_minggu'           => (int) $request->symptom_1,
            'batuk_berdahak_dan_berdarah' => (int) $request->symptom_2,
            'nafsu_makan_menurun'         => (int) $request->symptom_3,
            'berat_badan_menurun'         => (int) $request->symptom_4,
            'malaise'                     => (int) $request->symptom_5,
            'berkeringat_pada_malam_hari' => (int) $request->symptom_6,
            'demam'                       => (int) $request->symptom_7,
            'sesak_nafas'                 => (int) $request->symptom_8,
        ]);

        // Simpan hasil skrining
        $hasil = HasilSkrining::create([
            'gejala_id' => $gejala->gejala_id,
            'result'    => $diagnosis,
        ]);

        // ── 8. REDIRECT KE HALAMAN HASIL ─────────────────────────────
        return back()->with('detection_result', [
            'diagnosis'      => $diagnosis,
            'nama'           => $pasien->nama,
            'nik'            => $pasien->nik,
            'jenis_kelamin'  => $pasien->jenis_kelamin_label,
            'umur'           => $pasien->umur,
            'total_symptoms' => $gejala->total_gejala_positif,
        ]);
    }
}
