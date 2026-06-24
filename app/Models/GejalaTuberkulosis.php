<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GejalaTuberkulosis extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'gejala_tuberkulosis';

    /**
     * Primary key dari tabel.
     */
    protected $primaryKey = 'gejala_id';

    /**
     * Field yang boleh diisi massal.
     */
    protected $fillable = [
        'pasien_id',
        'batuk_gt_2_minggu',
        'batuk_berdahak_dan_berdarah',
        'nafsu_makan_menurun',
        'berat_badan_menurun',
        'malaise',
        'berkeringat_pada_malam_hari',
        'demam',
        'sesak_nafas',
    ];

    /**
     * Relasi ke data pasien.
     */
    public function pasien()
    {
        return $this->belongsTo(DataPasien::class, 'pasien_id', 'pasien_id');
    }

    /**
     * Relasi ke hasil skrining.
     */
    public function hasil()
    {
        return $this->hasOne(HasilSkrining::class, 'gejala_id', 'gejala_id');
    }

    /**
     * Total gejala yang dijawab "Ya" (bernilai 1).
     */
    public function getTotalGejalaPositifAttribute(): int
    {
        return collect([
            $this->batuk_gt_2_minggu,
            $this->batuk_berdahak_dan_berdarah,
            $this->nafsu_makan_menurun,
            $this->berat_badan_menurun,
            $this->malaise,
            $this->berkeringat_pada_malam_hari,
            $this->demam,
            $this->sesak_nafas,
        ])->sum();
    }
}
