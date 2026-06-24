<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataPasien extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'data_pasien';

    /**
     * Primary key dari tabel.
     */
    protected $primaryKey = 'pasien_id';

    /**
     * Field yang boleh diisi massal (mass assignment).
     */
    protected $fillable = [
        'nama',
        'nik',
        'umur',
        'jenis_kelamin',
        'alamat',
        'tanggal_lahir',
        'no_hp',
    ];

    /**
     * Cast tipe data.
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
        'umur'          => 'integer',
    ];

    /**
     * Relasi ke gejala tuberkulosis.
     */
    public function gejala()
    {
        return $this->hasMany(GejalaTuberkulosis::class, 'pasien_id', 'pasien_id');
    }

    /**
     * Label jenis kelamin yang lebih readable.
     */
    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Accessor untuk tgl_lahir (kompatibilitas dengan kode lama).
     */
    public function getTglLahirAttribute()
    {
        return $this->tanggal_lahir;
    }

    /**
     * Accessor untuk diagnosis (kompatibilitas dengan kode lama).
     * Mengambil hasil skrining terbaru dari riwayat gejala pasien.
     */
    public function getDiagnosisAttribute()
    {
        $latestSymptom = $this->gejala()->latest()->first();
        if ($latestSymptom) {
            $latestResult = $latestSymptom->hasil()->first();
            return $latestResult ? $latestResult->result : 'Non Tuberkulosis';
        }
        return 'Non Tuberkulosis';
    }

    /**
     * Accessor untuk total_gejala_positif (kompatibilitas dengan kode lama).
     * Mengambil total gejala positif dari skrining terbaru.
     */
    public function getTotalGejalaPositifAttribute(): int
    {
        $latestSymptom = $this->gejala()->latest()->first();
        return $latestSymptom ? $latestSymptom->total_gejala_positif : 0;
    }
}
