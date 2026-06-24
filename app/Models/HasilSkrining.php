<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HasilSkrining extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'hasil_skrining';

    /**
     * Primary key dari tabel.
     */
    protected $primaryKey = 'result_id';

    /**
     * Field yang boleh diisi massal.
     */
    protected $fillable = [
        'gejala_id',
        'result',
    ];

    /**
     * Relasi ke gejala tuberkulosis.
     */
    public function gejala()
    {
        return $this->belongsTo(GejalaTuberkulosis::class, 'gejala_id', 'gejala_id');
    }

    // ── ACCESSORS FOR BACKWARD COMPATIBILITY WITH DataPasien VIEWS ──

    public function getNamaAttribute()
    {
        return $this->gejala->pasien->nama;
    }

    public function getNikAttribute()
    {
        return $this->gejala->pasien->nik;
    }

    public function getNoHpAttribute()
    {
        return $this->gejala->pasien->no_hp;
    }

    public function getUmurAttribute()
    {
        return $this->gejala->pasien->umur;
    }

    public function getAlamatAttribute()
    {
        return $this->gejala->pasien->alamat;
    }

    public function getJenisKelaminAttribute()
    {
        return $this->gejala->pasien->jenis_kelamin;
    }

    public function getJenisKelaminLabelAttribute()
    {
        return $this->gejala->pasien->jenis_kelamin_label;
    }

    public function getTglLahirAttribute()
    {
        return $this->gejala->pasien->tanggal_lahir;
    }

    public function getDiagnosisAttribute()
    {
        return $this->result;
    }

    public function getTotalGejalaPositifAttribute()
    {
        return $this->gejala->total_gejala_positif;
    }

    public function getSymptom1Attribute()
    {
        return $this->gejala->batuk_gt_2_minggu;
    }

    public function getSymptom2Attribute()
    {
        return $this->gejala->batuk_berdahak_dan_berdarah;
    }

    public function getSymptom3Attribute()
    {
        return $this->gejala->nafsu_makan_menurun;
    }

    public function getSymptom4Attribute()
    {
        return $this->gejala->berat_badan_menurun;
    }

    public function getSymptom5Attribute()
    {
        return $this->gejala->malaise;
    }

    public function getSymptom6Attribute()
    {
        return $this->gejala->berkeringat_pada_malam_hari;
    }

    public function getSymptom7Attribute()
    {
        return $this->gejala->demam;
    }

    public function getSymptom8Attribute()
    {
        return $this->gejala->sesak_nafas;
    }
}
