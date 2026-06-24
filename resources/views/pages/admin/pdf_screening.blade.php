<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Skrining TBC</title>
    <style>
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0056B3;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 18px;
            color: #0056B3;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }

        .meta-info {
            margin-bottom: 15px;
            font-size: 11px;
        }

        .meta-info table {
            width: 100%;
        }

        .meta-info td {
            padding: 2px 0;
        }

        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 8px;
        }

        .table-data th,
        .table-data td {
            border: 1px solid #ddd;
            padding: 3px 4px;
            text-align: left;
        }

        .table-data th {
            background-color: #f5f5f5;
            font-weight: bold;
            color: #0056B3;
            text-transform: uppercase;
            font-size: 8px;
        }

        .table-data tr:nth-child(even) {
            background-color: #fafafa;
        }

        .badge {
            display: inline-block;
            padding: 2px 4px;
            border-radius: 4px;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-tb {
            background-color: #FDE8E8;
            color: #9C1A1A;
            border: 1px solid #F8B4B4;
        }

        .badge-nontb {
            background-color: #DEF7EC;
            color: #03543F;
            border: 1px solid #BCF0DA;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #777;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Laporan Hasil Skrining Tuberkulosis (TBC)</h1>
        <p>Puskesmas Jelbuk - Sistem Informasi Deteksi Dini TBC</p>
    </div>

    <div class="meta-info">
        <table>
            <tr>
                <td style="width: 15%;"><strong>Dicetak Oleh:</strong></td>
                <td style="width: 35%;">Administrator</td>
                <td style="width: 15%;"><strong>Tanggal Cetak:</strong></td>
                <td style="width: 35%;">{{ date('d-m-Y H:i') }} WIB</td>
            </tr>
            <tr>
                <td><strong>Periode Laporan:</strong></td>
                <td>
                    @if ($request->filled('start_date') && $request->filled('end_date'))
                        {{ \Carbon\Carbon::parse($request->start_date)->format('d M Y') }} s/d
                        {{ \Carbon\Carbon::parse($request->end_date)->format('d M Y') }}
                    @elseif($request->filled('start_date'))
                        Sejak {{ \Carbon\Carbon::parse($request->start_date)->format('d M Y') }}
                    @elseif($request->filled('end_date'))
                        Hingga {{ \Carbon\Carbon::parse($request->end_date)->format('d M Y') }}
                    @else
                        Semua Periode
                    @endif
                </td>
                <td><strong>Total Data:</strong></td>
                <td>{{ count($screenings) }} data</td>
            </tr>
            @if ($request->filled('status'))
                <tr>
                    <td><strong>Filter Status:</strong></td>
                    <td colspan="3">{{ $request->status }}</td>
                </tr>
            @endif
        </table>
    </div>

    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 3%; text-align: center;">No</th>
                <th style="width: 8%;">Tanggal</th>
                <th style="width: 10%;">Nama Pasien</th>
                <th style="width: 10%;">NIK</th>
                <th style="width: 8%;">No. HP</th>
                <th style="width: 4%;">Gender</th>
                <th style="width: 6%;">Tgl Lahir</th>
                <th style="width: 4%;">Umur</th>
                <th style="width: 11%;">Alamat</th>
                <th style="width: 4%; text-align: center;">Batuk > 2 Minggu</th>
                <th style="width: 4%; text-align: center;">Batuk Berdahak & Berdarah</th>
                <th style="width: 4%; text-align: center;">Nafsu Makan Menurun</th>
                <th style="width: 4%; text-align: center;">Berat Badan Menurun</th>
                <th style="width: 4%; text-align: center;">Malaise / Lemah</th>
                <th style="width: 4%; text-align: center;">Berkeringat Malam</th>
                <th style="width: 4%; text-align: center;">Demam</th>
                <th style="width: 4%; text-align: center;">Sesak Napas</th>
                <th style="width: 6%;">Diagnosis</th>
            </tr>
        </thead>
        <tbody>
            @forelse($screenings as $index => $row)
                @php $isTB = $row->diagnosis === 'Tuberkulosis'; @endphp
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $row->created_at->format('d-m-Y H:i') }}</td>
                    <td><strong>{{ $row->nama }}</strong></td>
                    <td style="font-family: monospace;">{{ $row->nik }}</td>
                    <td>{{ $row->no_hp }}</td>
                    <td>{{ $row->jenis_kelamin_label }}</td>
                    <td>{{ $row->tgl_lahir->format('d-m-Y') }}</td>
                    <td>{{ $row->umur }} Thn</td>
                    <td>{{ $row->alamat }}</td>
                    <td style="text-align: center;">{{ $row->symptom_1 ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align: center;">{{ $row->symptom_2 ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align: center;">{{ $row->symptom_3 ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align: center;">{{ $row->symptom_4 ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align: center;">{{ $row->symptom_5 ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align: center;">{{ $row->symptom_6 ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align: center;">{{ $row->symptom_7 ? 'Ya' : 'Tidak' }}</td>
                    <td style="text-align: center;">{{ $row->symptom_8 ? 'Ya' : 'Tidak' }}</td>
                    <td>
                        @if ($isTB)
                            <span class="badge badge-tb">Tuberkulosis</span>
                        @else
                            <span class="badge badge-nontb">Non Tuberkulosis</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="19" style="text-align: center; padding: 20px; color: #777;">
                        Tidak ada data riwayat skrining ditemukan untuk kriteria ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan Sistem Deteksi TBC Naive Bayes | Halaman <span class="page-number"></span></p>
    </div>

</body>

</html>
