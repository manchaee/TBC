<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataPasien;
use App\Models\HasilSkrining;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function index()
    {
        $totalSkrining  = HasilSkrining::count();
        $totalTB        = HasilSkrining::where('result', 'Tuberkulosis')->count();
        $totalNonTB     = HasilSkrining::where('result', 'Non Tuberkulosis')->count();
        $recentSkrining = HasilSkrining::with('gejala.pasien')->latest()->take(5)->get();

        return view('pages.admin.dashboard', compact(
            'totalSkrining',
            'totalTB',
            'totalNonTB',
            'recentSkrining'
        ));
    }

    /**
     * Show the patients data management page from data_pasien.
     */
    public function patients(Request $request)
    {
        $query = DataPasien::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $patients = $query->paginate(10)->withQueryString();

        return view('pages.admin.patient', compact('patients'));
    }

    public function historyScreening(Request $request)
    {
        $query = HasilSkrining::with('gejala.pasien')
            ->select('hasil_skrining.*')
            ->join('gejala_tuberkulosis', 'hasil_skrining.gejala_id', '=', 'gejala_tuberkulosis.gejala_id')
            ->join('data_pasien', 'gejala_tuberkulosis.pasien_id', '=', 'data_pasien.pasien_id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('data_pasien.nama', 'like', "%{$search}%")
                  ->orWhere('data_pasien.nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('hasil_skrining.result', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('hasil_skrining.created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('hasil_skrining.created_at', '<=', $request->end_date);
        }

        $query->orderBy('hasil_skrining.created_at', 'desc');

        $screenings = $query->paginate(15)->withQueryString();

        return view('pages.admin.history_screening', compact('screenings'));
    }

    public function exportPDF(Request $request)
    {
        $query = HasilSkrining::with('gejala.pasien')
            ->select('hasil_skrining.*')
            ->join('gejala_tuberkulosis', 'hasil_skrining.gejala_id', '=', 'gejala_tuberkulosis.gejala_id')
            ->join('data_pasien', 'gejala_tuberkulosis.pasien_id', '=', 'data_pasien.pasien_id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('data_pasien.nama', 'like', "%{$search}%")
                  ->orWhere('data_pasien.nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('hasil_skrining.result', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('hasil_skrining.created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('hasil_skrining.created_at', '<=', $request->end_date);
        }

        $query->orderBy('hasil_skrining.created_at', 'asc');

        $screenings = $query->get();

        $pdf = Pdf::loadView('pages.admin.pdf_screening', compact('screenings', 'request'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('laporan_skrining_tbc_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = HasilSkrining::with('gejala.pasien')
            ->select('hasil_skrining.*')
            ->join('gejala_tuberkulosis', 'hasil_skrining.gejala_id', '=', 'gejala_tuberkulosis.gejala_id')
            ->join('data_pasien', 'gejala_tuberkulosis.pasien_id', '=', 'data_pasien.pasien_id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('data_pasien.nama', 'like', "%{$search}%")
                  ->orWhere('data_pasien.nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('hasil_skrining.result', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('hasil_skrining.created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('hasil_skrining.created_at', '<=', $request->end_date);
        }

        $query->orderBy('hasil_skrining.created_at', 'asc');

        $screenings = $query->get();
        $filename = 'laporan_skrining_tbc_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($screenings) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper Excel encoding
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($file, [
                'No',
                'Tanggal Skrining',
                'Nama Pasien',
                'NIK',
                'No. HP',
                'Jenis Kelamin',
                'Tanggal Lahir',
                'Umur (Tahun)',
                'Alamat',
                'Batuk > 2 Minggu',
                'Batuk Berdahak & Berdarah',
                'Nafsu Makan Menurun',
                'Berat Badan Menurun',
                'Malaise / Lemah',
                'Berkeringat Malam',
                'Demam',
                'Sesak Napas',
                'Diagnosis'
            ], ';');

            foreach ($screenings as $index => $row) {
                fputcsv($file, [
                    $index + 1,
                    $row->created_at->format('d-m-Y H:i'),
                    $row->nama,
                    $row->nik,
                    $row->no_hp,
                    $row->jenis_kelamin_label,
                    $row->tgl_lahir->format('d-m-Y'),
                    $row->umur,
                    $row->alamat,
                    $row->symptom_1 ? 'Ya' : 'Tidak',
                    $row->symptom_2 ? 'Ya' : 'Tidak',
                    $row->symptom_3 ? 'Ya' : 'Tidak',
                    $row->symptom_4 ? 'Ya' : 'Tidak',
                    $row->symptom_5 ? 'Ya' : 'Tidak',
                    $row->symptom_6 ? 'Ya' : 'Tidak',
                    $row->symptom_7 ? 'Ya' : 'Tidak',
                    $row->symptom_8 ? 'Ya' : 'Tidak',
                    $row->diagnosis
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
