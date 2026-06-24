<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pasien', function (Blueprint $table) {
            $table->id('pasien_id');
            $table->string('nama', 50);
            $table->string('nik', 16)->unique();
            $table->unsignedTinyInteger('umur');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->text('alamat');
            $table->date('tanggal_lahir');
            $table->string('no_hp', 20);
            $table->timestamps();
        });

        Schema::create('gejala_tuberkulosis', function (Blueprint $table) {
            $table->id('gejala_id');
            $table->foreignId('pasien_id')->constrained('data_pasien', 'pasien_id')->onDelete('cascade');
            $table->tinyInteger('batuk_gt_2_minggu')->comment('Batuk > 2 minggu');
            $table->tinyInteger('batuk_berdahak_dan_berdarah')->comment('Batuk berdahak & berdarah');
            $table->tinyInteger('nafsu_makan_menurun')->comment('Nafsu makan menurun');
            $table->tinyInteger('berat_badan_menurun')->comment('Berat badan menurun');
            $table->tinyInteger('malaise')->comment('Malaise');
            $table->tinyInteger('berkeringat_pada_malam_hari')->comment('Berkeringat pada malam hari');
            $table->tinyInteger('demam')->comment('Demam');
            $table->tinyInteger('sesak_nafas')->comment('Sesak napas');
            $table->timestamps();
        });

        Schema::create('hasil_skrining', function (Blueprint $table) {
            $table->id('result_id');
            $table->foreignId('gejala_id')->constrained('gejala_tuberkulosis', 'gejala_id')->onDelete('cascade');
            $table->string('result');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_skrining');
        Schema::dropIfExists('gejala_tuberkulosis');
        Schema::dropIfExists('data_pasien');
    }
};
