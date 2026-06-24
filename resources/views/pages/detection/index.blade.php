@extends('layouts.main')

@section('content')
<div class="pt-24 pb-stack-lg bg-background min-h-screen">
<div class="max-w-[1200px] mx-auto px-gutter">

{{-- ── Page Header ─────────────────────────────────── --}}
<section class="mb-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="max-w-2xl">
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-label-md text-on-surface-variant mb-4">
                <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary font-medium">Skrining</span>
            </nav>

            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-primary-fixed rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1;">clinical_notes</span>
                </div>
                <span class="hs-badge">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-secondary"></span>
                    </span>
                    Sistem Aktif
                </span>
            </div>

            <h1 class="text-headline-lg font-headline-lg text-primary mb-3">
                Kuesioner Skrining Tuberkulosis
            </h1>
            <p class="text-body-lg font-body-lg text-on-surface-variant">
                Deteksi dini adalah langkah pertama menuju pemulihan klinis.
                Jawab pertanyaan berikut berdasarkan kondisi kesehatan anda saat ini
                secara jujur untuk mendapatkan analisis klinis awal.
            </p>
        </div>

        <div class="hidden md:flex flex-col gap-3 min-w-[220px]">
            <div class="bg-secondary-container text-on-secondary-container px-4 py-3 rounded-xl flex items-center gap-3">
                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">verified_user</span>
                <span class="text-label-md font-label-md">Protokol Terverifikasi Klinis</span>
            </div>
            <div class="bg-primary-fixed text-primary px-4 py-3 rounded-xl flex items-center gap-3">
                <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">lock</span>
                <span class="text-label-md font-label-md">Data Terenkripsi & Anonim</span>
            </div>
        </div>
    </div>
</section>

{{-- ── Result View ─────────────────────────────────── --}}
@if(session('detection_result'))
@php
    $result    = session('detection_result');
    $diagnosis = $result['diagnosis'];
    $total     = $result['total_symptoms'];
    $nama      = $result['nama'] ?? '-';
    $nik       = $result['nik'] ?? '-';
    $kelamin   = $result['jenis_kelamin'] ?? '-';
    $umur      = $result['umur'] ?? '-';
    $isTB      = $diagnosis === 'Tuberkulosis';
    $isHighRisk = $isTB;
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-md items-start">

    {{-- Sidebar --}}
    <aside class="lg:col-span-4 space-y-stack-md order-2 lg:order-1">

        {{-- Identitas Pasien --}}
        <div class="hs-card p-stack-md">
            <h3 class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider mb-3">Identitas Pasien</h3>
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-base flex-shrink-0 mt-0.5">person</span>
                    <div>
                        <p class="text-xs text-on-surface-variant">Nama</p>
                        <p class="text-label-md font-label-md text-on-surface">{{ $nama }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-base flex-shrink-0 mt-0.5">id_card</span>
                    <div>
                        <p class="text-xs text-on-surface-variant">NIK</p>
                        <p class="text-label-md font-label-md text-on-surface font-mono">{{ $nik }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary text-base flex-shrink-0 mt-0.5">wc</span>
                        <div>
                            <p class="text-xs text-on-surface-variant">Jenis Kelamin</p>
                            <p class="text-label-md font-label-md text-on-surface">{{ $kelamin }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-primary text-base flex-shrink-0 mt-0.5">elderly</span>
                        <div>
                            <p class="text-xs text-on-surface-variant">Umur</p>
                            <p class="text-label-md font-label-md text-on-surface">{{ $umur }} tahun</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Metodologi --}}
        <div class="hs-card p-stack-md">
            <h3 class="text-headline-md font-headline-md text-primary mb-4">Metodologi</h3>
            <p class="text-body-md font-body-md text-on-surface-variant mb-4">
                Jawaban Anda dianalisis menggunakan
                <span class="font-bold text-secondary">Naive Bayes Classifier</span>,
                algoritma machine learning probabilistik yang handal dalam menangani ketidakpastian klinis.
            </p>
            <div class="flex items-center gap-4 p-4 bg-surface-container-low rounded-lg">
                <div class="h-10 w-10 bg-primary-fixed flex items-center justify-center rounded-full text-primary">
                    <span class="material-symbols-outlined">analytics</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md text-on-surface">Presisi Algoritmik</p>
                    <p class="text-xs text-on-surface-variant">Pemrosesan data klinis</p>
                </div>
            </div>
        </div>

    </aside>

    {{-- Result Card --}}
    <div class="lg:col-span-8 order-1 lg:order-2">
        <div class="hs-card p-stack-lg text-center">

            {{-- Status Icon --}}
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full mb-6
                        {{ $isHighRisk ? 'bg-error-container' : 'bg-secondary-container' }}">
                @if($isHighRisk)
                    <span class="material-symbols-outlined text-error" style="font-size:52px; font-variation-settings:'FILL' 1;">warning</span>
                @else
                    <span class="material-symbols-outlined text-secondary" style="font-size:52px; font-variation-settings:'FILL' 1;">check_circle</span>
                @endif
            </div>

            <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider mb-2">
                Hasil Prediksi Skrining Naive Bayes
            </p>

            <h2 class="text-headline-lg font-headline-lg mb-6
                       {{ $isTB ? 'text-error' : 'text-secondary' }}">
                {{ $diagnosis }}
            </h2>

            {{-- Recommendation --}}
            @if($isHighRisk)
            {{-- Alert TBC --}}
            <div class="bg-error-container rounded-xl p-5 text-left mb-4 flex items-start gap-4">
                <span class="material-symbols-outlined text-on-error-container mt-0.5 flex-shrink-0"
                      style="font-variation-settings:'FILL' 1;">emergency</span>
                <div>
                    <p class="font-bold text-on-error-container mb-1">Perlu Tindakan Segera!</p>
                    <p class="text-body-md text-on-error-container">
                        Terdapat indikasi gejala TBC signifikan. Segera periksakan diri ke
                        <span class="font-bold">Puskesmas Jelbuk</span> untuk tes dahak dan pemeriksaan lebih lanjut.
                    </p>
                </div>
            </div>

            {{-- Info PJ --}}
            <div class="bg-surface-container border border-outline-variant rounded-xl p-4 text-left mb-8 flex items-center justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold shrink-0">
                        A
                    </div>
                    <div>
                        <p class="text-xs text-on-surface-variant">Penanggung Jawab</p>
                        <p class="font-bold text-on-surface">Aang</p>
                        <p class="text-xs text-on-surface-variant">+62 877-5773-6316</p>
                    </div>
                </div>
                <a href="https://wa.me/6287757736316?text=Halo%20Pak%20Aang%2C%20saya%20baru%20melakukan%20skrining%20TBC%20dan%20hasilnya%20terindikasi%20Tuberkulosis.%20Saya%20ingin%20berkonsultasi%20lebih%20lanjut."
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-medium text-sm
                          bg-[#25D366] text-white hover:bg-[#1ebe5d] transition-colors shadow-sm whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-5 h-5 fill-white">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Hubungi via WhatsApp
                </a>
            </div>
            @else
            <div class="bg-secondary-container rounded-xl p-5 text-left mb-8 flex items-start gap-4">
                <span class="material-symbols-outlined text-on-secondary-container mt-0.5 flex-shrink-0"
                      style="font-variation-settings:'FILL' 1;">check_circle</span>
                <div>
                    <p class="font-bold text-on-secondary-container mb-1">Kondisi Relatif Aman</p>
                    <p class="text-body-md text-on-secondary-container">
                        Kondisi Anda relatif aman dari indikasi klinis TBC. Tetap jaga pola hidup sehat,
                        konsumsi makanan bergizi, dan lakukan olahraga teratur.
                    </p>
                </div>
            </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('detection.index') }}"
                   class="hs-btn-primary">
                    <span class="material-symbols-outlined">refresh</span>
                    Ulangi Skrining
                </a>
                <a href="/"
                   class="hs-btn-secondary">
                    <span class="material-symbols-outlined">home</span>
                    Kembali ke Beranda
                </a>
            </div>

            <p class="text-label-md text-on-surface-variant mt-6 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-sm">info</span>
                Analisis ini merupakan skrining awal, bukan diagnosa pasti.
            </p>
        </div>
    </div>
</div>

@else
{{-- ── Questionnaire Form ───────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-stack-md items-start">

    {{-- Sidebar --}}
    <aside class="lg:col-span-4 space-y-stack-md order-2 lg:order-1">

        {{-- Methodology Card --}}
        <div class="hs-card p-stack-md">
            <h3 class="text-headline-md font-headline-md text-primary mb-4">Metodologi</h3>
            <p class="text-body-md font-body-md text-on-surface-variant mb-6">
                Jawaban Anda dianalisis menggunakan
                <span class="font-bold text-secondary">Naive Bayes Classifier</span>,
                algoritma machine learning probabilistik yang digunakan dalam diagnostik medis
                karena keandalannya dalam menangani ketidakpastian klinis.
            </p>
            <div class="flex items-center gap-4 p-4 bg-surface-container-low rounded-lg border border-outline-variant">
                <div class="h-10 w-10 bg-primary-fixed flex items-center justify-center rounded-full text-primary flex-shrink-0">
                    <span class="material-symbols-outlined">analytics</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md text-on-surface">Presisi Algoritmik</p>
                    <p class="text-xs text-on-surface-variant">Pemrosesan data klinis berbasis probabilitas</p>
                </div>
            </div>
        </div>

        {{-- Privacy Card --}}
        <div class="hs-card p-stack-md overflow-hidden relative">
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <span class="material-symbols-outlined text-6xl">medical_services</span>
            </div>
            <h3 class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider mb-2">Privasi Pasien</h3>
            <p class="text-body-md font-body-md text-on-surface mb-4">
                Semua data skrining dienkripsi dan diproses secara anonim untuk memastikan
                kerahasiaan pasien yang maksimal sesuai standar klinis.
            </p>
            <div class="flex gap-2 flex-wrap">
                <span class="hs-badge">
                    <span class="material-symbols-outlined text-xs">lock</span>
                    Terenkripsi
                </span>
                <span class="hs-badge">
                    <span class="material-symbols-outlined text-xs">visibility_off</span>
                    Anonim
                </span>
            </div>
        </div>

        {{-- Info Steps Card --}}
        <div class="hs-card p-stack-md">
            <h3 class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider mb-4">Cara Pengisian</h3>
            <div class="space-y-3">
                <div class="flex gap-3 items-start">
                    <div class="w-6 h-6 bg-primary rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-on-primary text-xs font-bold">1</span>
                    </div>
                    <p class="text-label-md text-on-surface-variant">Baca setiap pertanyaan dengan seksama</p>
                </div>
                <div class="flex gap-3 items-start">
                    <div class="w-6 h-6 bg-primary rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-on-primary text-xs font-bold">2</span>
                    </div>
                    <p class="text-label-md text-on-surface-variant">Pilih <strong>Ya</strong> atau <strong>Tidak</strong> sesuai kondisi anda</p>
                </div>
                <div class="flex gap-3 items-start">
                    <div class="w-6 h-6 bg-primary rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-on-primary text-xs font-bold">3</span>
                    </div>
                    <p class="text-label-md text-on-surface-variant">Klik <strong>Analisis Sekarang</strong> setelah semua terisi</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Form Column --}}
    <div class="lg:col-span-8 space-y-stack-md order-1 lg:order-2">
        <form action="{{ route('detection.analyze') }}" method="POST"
              id="screening-form"
              x-data="screeningForm()" @submit.prevent="handleSubmit">
            @csrf

            {{-- Progress Header --}}
            <div class="hs-card p-5 mb-2">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="text-label-md font-label-md text-primary">Progress Skrining</p>
                        <p class="text-xs text-on-surface-variant mt-0.5">Jawab semua 8 pertanyaan</p>
                    </div>
                    <span class="text-headline-md font-headline-md text-primary"
                          x-text="answered + '/8'">0/8</span>
                </div>
                <div class="w-full bg-surface-container-highest h-2.5 rounded-full overflow-hidden">
                    <div class="bg-primary h-full rounded-full transition-all duration-500"
                         :style="'width:' + (answered/8*100) + '%'"></div>
                </div>
            </div>

            @if($errors->any())
            <div class="bg-error-container border border-error rounded-xl p-4 flex items-start gap-3">
                <span class="material-symbols-outlined text-error flex-shrink-0" style="font-variation-settings:'FILL' 1;">error</span>
                <div>
                    <p class="font-bold text-on-error-container">Harap lengkapi semua pertanyaan</p>
                    <p class="text-label-md text-on-error-container">Semua 8 gejala wajib dijawab sebelum mengirim analisis.</p>
                </div>
            </div>
            @endif

            {{-- Questions --}}
            @php
                $symptoms = [
                    1 => ['q' => 'Apakah anda mengalami batuk selama lebih dari 2 minggu?',           'icon' => 'cognition_2'],
                    2 => ['q' => 'Apakah batuk anda mengeluarkan dahak dan/atau berdarah?',           'icon' => 'bloodtype'],
                    3 => ['q' => 'Apakah nafsu makan anda menurun?',                  'icon' => 'no_food'],
                    4 => ['q' => 'Apakah berat badan anda menurun tanpa alasan yang jelas?',          'icon' => 'monitor_weight'],
                    5 => ['q' => 'Apakah anda merasa lemah, letih, atau lesu secara terus-menerus?', 'icon' => 'battery_low'],
                    6 => ['q' => 'Apakah anda sering berkeringat pada malam hari tanpa aktivitas?',  'icon' => 'thermostat'],
                    7 => ['q' => 'Apakah anda mengalami demam atau meriang yang hilang timbul?',     'icon' => 'thermometer'],
                    8 => ['q' => 'Apakah anda merasa sesak napas?',                           'icon' => 'pulmonology'],
                ];
            @endphp

            <div class="hs-card divide-y divide-outline-variant overflow-hidden">
                @foreach($symptoms as $index => $item)
                <div class="p-5 hover:bg-surface-container-lowest transition-colors"
                     x-data="{ picked: null }">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">

                        {{-- Number + Icon + Question --}}
                        <div class="flex gap-4 flex-1">
                            <div class="flex-shrink-0 flex items-center gap-1">
                                <div class="w-8 h-8 bg-primary-fixed rounded-lg flex items-center justify-center">
                                    <span class="text-primary font-bold text-sm">{{ str_pad($index, 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                
                            </div>
                            <label for="symptom_{{ $index }}_ya"
                                   class="text-body-md font-body-md text-on-surface cursor-pointer leading-snug">
                                {{ $item['q'] }}
                            </label>
                        </div>

                        {{-- Ya / Tidak Toggle --}}
                        <div class="flex gap-2 flex-shrink-0 sm:ml-4"
                             x-on:change="answered = document.querySelectorAll('input[type=radio]:checked').length">

                            {{-- Ya --}}
                            <label class="cursor-pointer">
                                <input type="radio" name="symptom_{{ $index }}" value="1"
                                       id="symptom_{{ $index }}_ya" class="sr-only"
                                       x-on:change="picked = 1" required/>
                                <span class="px-5 py-2 rounded-lg border text-label-md font-label-md transition-all inline-block select-none
                                             border-outline-variant text-on-surface-variant
                                             hover:border-on-primary hover:text-on-primary
                                             cursor-pointer"
                                      :class="picked === 1
                                              ? 'bg-primary text-white border-primary shadow-sm'
                                              : 'bg-on-primary-outline-variant text-on-primary hover:border-on-primary hover:text-on-primary'"
                                      @click="picked = 1">
                                    Ya
                                </span>
                            </label>

                            {{-- Tidak --}}
                            <label class="cursor-pointer">
                                <input type="radio" name="symptom_{{ $index }}" value="0"
                                       id="symptom_{{ $index }}_tidak" class="sr-only"
                                       x-on:change="picked = 0"/>
                                <span class="px-5 py-2 rounded-lg border text-label-md font-label-md transition-all inline-block select-none
                                             cursor-pointer"
                                      :class="picked === 0
                                              ? 'bg-primary text-white border-outline shadow-sm'
                                              : 'bg-surface border-outline-variant text-on-surface-variant hover:border-outline hover:text-on-surface'"
                                      @click="picked = 0">
                                    Tidak
                                </span>
                            </label>
                        </div>
                    </div>

                    @error("symptom_{$index}")
                        <p class="mt-2 text-sm text-error flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">error</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
                @endforeach
            </div>

            {{-- Submit --}}
            <div class="flex flex-col items-center pt-5">
                <button type="button"
                        @click="openIdentityModal()"
                        class="w-full md:w-auto min-w-[320px] bg-primary text-on-primary h-14 rounded-xl
                               font-button-text text-button-text hover:bg-primary-container transition-all
                               flex items-center justify-center gap-3 shadow-md hover:shadow-lg
                               active:scale-95 disabled:opacity-50"
                        :disabled="answered < 8"
                        :class="answered < 8 ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer'">
                    <span class="material-symbols-outlined">psychology</span>
                    Analisis Sekarang
                </button>

                <p class="text-label-md text-on-surface-variant mt-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">info</span>
                    Analisis ini merupakan skrining awal, bukan diagnosis pasti.
                </p>
            </div>
        </form>
    </div>
</div>

{{-- ══ MODAL IDENTITAS PASIEN ════════════════════════════════════════════ --}}
<div id="identity-modal"
     x-data="identityModal()"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     @keydown.escape.window="closeModal()">

    {{-- Overlay --}}
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeModal()"></div>

    {{-- Modal Panel --}}
    <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto bg-surface rounded-2xl shadow-2xl border border-outline-variant"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-4">

        {{-- Modal Header --}}
        <div class="sticky top-0 bg-surface border-b border-outline-variant px-6 pt-6 pb-4 rounded-t-2xl z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary-fixed rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1;">badge</span>
                    </div>
                    <div>
                        <h2 class="text-headline-sm font-headline-sm text-primary">Identitas Pasien</h2>
                        <p class="text-label-md text-on-surface-variant">Lengkapi data diri sebelum analisis</p>
                    </div>
                </div>
                <button type="button" @click="closeModal()"
                        class="w-9 h-9 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <form @submit.prevent="submitAll()" class="px-6 py-5 space-y-5" novalidate>

            {{-- Nama & NIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Nama --}}
                <div>
                    <label class="block text-label-md font-label-md text-on-surface mb-1.5">
                        <span class="material-symbols-outlined text-sm align-middle text-primary mr-1">person</span>
                        Nama Lengkap <span class="text-error">*</span>
                    </label>
                    <input type="text" name="nama" x-model="form.nama"
                           placeholder="Masukkan nama lengkap"
                           class="w-full px-4 py-2.5 rounded-xl border border-outline-variant bg-surface-container-lowest
                                  text-body-md text-on-surface placeholder-on-surface-variant/50
                                  focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition"
                           :class="errors.nama ? 'border-error ring-1 ring-error' : ''">
                    <p x-show="errors.nama" x-text="errors.nama" class="mt-1 text-xs text-error"></p>
                </div>

                {{-- NIK --}}
                <div>
                    <label class="block text-label-md font-label-md text-on-surface mb-1.5">
                        <span class="material-symbols-outlined text-sm align-middle text-primary mr-1">id_card</span>
                        NIK <span class="text-error">*</span>
                    </label>
                    <input type="text" name="nik" x-model="form.nik"
                           maxlength="16" inputmode="numeric"
                           placeholder="16 digit NIK"
                           class="w-full px-4 py-2.5 rounded-xl border border-outline-variant bg-surface-container-lowest
                                  text-body-md text-on-surface placeholder-on-surface-variant/50
                                  focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition"
                           :class="errors.nik ? 'border-error ring-1 ring-error' : ''">
                    <p x-show="errors.nik" x-text="errors.nik" class="mt-1 text-xs text-error"></p>
                </div>
            </div>

            {{-- No HP & Jenis Kelamin --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- No HP --}}
                <div>
                    <label class="block text-label-md font-label-md text-on-surface mb-1.5">
                        <span class="material-symbols-outlined text-sm align-middle text-primary mr-1">phone</span>
                        No. Handphone <span class="text-error">*</span>
                    </label>
                    <input type="tel" name="no_hp" x-model="form.no_hp"
                           placeholder="Contoh: 08123456789"
                           class="w-full px-4 py-2.5 rounded-xl border border-outline-variant bg-surface-container-lowest
                                  text-body-md text-on-surface placeholder-on-surface-variant/50
                                  focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition"
                           :class="errors.no_hp ? 'border-error ring-1 ring-error' : ''">
                    <p x-show="errors.no_hp" x-text="errors.no_hp" class="mt-1 text-xs text-error"></p>
                </div>

                {{-- Jenis Kelamin --}}
                <div>
                    <label class="block text-label-md font-label-md text-on-surface mb-1.5">
                        <span class="material-symbols-outlined text-sm align-middle text-primary mr-1">wc</span>
                        Jenis Kelamin <span class="text-error">*</span>
                    </label>
                    <div class="flex gap-3 mt-1">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="L" x-model="form.jenis_kelamin" class="sr-only">
                            <span class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border text-label-md font-label-md transition-all"
                                  :class="form.jenis_kelamin === 'L'
                                          ? 'bg-primary text-on-primary border-primary shadow-sm'
                                          : 'bg-surface border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary'">
                                <span class="material-symbols-outlined text-base">male</span>
                                Laki-laki
                            </span>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="P" x-model="form.jenis_kelamin" class="sr-only">
                            <span class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border text-label-md font-label-md transition-all"
                                  :class="form.jenis_kelamin === 'P'
                                          ? 'bg-secondary text-on-secondary border-secondary shadow-sm'
                                          : 'bg-surface border-outline-variant text-on-surface-variant hover:border-secondary hover:text-secondary'">
                                <span class="material-symbols-outlined text-base">female</span>
                                Perempuan
                            </span>
                        </label>
                    </div>
                    <p x-show="errors.jenis_kelamin" x-text="errors.jenis_kelamin" class="mt-1 text-xs text-error"></p>
                </div>
            </div>

            {{-- Tgl Lahir & Umur --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Tgl Lahir --}}
                <div>
                    <label class="block text-label-md font-label-md text-on-surface mb-1.5">
                        <span class="material-symbols-outlined text-sm align-middle text-primary mr-1">cake</span>
                        Tanggal Lahir <span class="text-error">*</span>
                    </label>
                    <input type="date" name="tgl_lahir" x-model="form.tgl_lahir"
                           @change="hitungUmur()"
                           :max="today"
                           class="w-full px-4 py-2.5 rounded-xl border border-outline-variant bg-surface-container-lowest
                                  text-body-md text-on-surface
                                  focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition"
                           :class="errors.tgl_lahir ? 'border-error ring-1 ring-error' : ''">
                    <p x-show="errors.tgl_lahir" x-text="errors.tgl_lahir" class="mt-1 text-xs text-error"></p>
                </div>

                {{-- Umur (auto) --}}
                <div>
                    <label class="block text-label-md font-label-md text-on-surface mb-1.5">
                        <span class="material-symbols-outlined text-sm align-middle text-primary mr-1">elderly</span>
                        Umur (Tahun)
                    </label>
                    <div class="relative">
                        <input type="number" name="umur" x-model="form.umur"
                               min="0" max="120"
                               placeholder="Otomatis dari Tgl Lahir"
                               class="w-full px-4 py-2.5 rounded-xl border border-outline-variant bg-surface-container-lowest
                                      text-body-md text-on-surface placeholder-on-surface-variant/50
                                      focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition">
                        <span x-show="form.umur" class="absolute right-3 top-1/2 -translate-y-1/2 text-label-md text-on-surface-variant">tahun</span>
                    </div>
                </div>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-label-md font-label-md text-on-surface mb-1.5">
                    <span class="material-symbols-outlined text-sm align-middle text-primary mr-1">home_pin</span>
                    Alamat Lengkap <span class="text-error">*</span>
                </label>
                <textarea name="alamat" x-model="form.alamat" rows="3"
                          placeholder="Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota"
                          class="w-full px-4 py-2.5 rounded-xl border border-outline-variant bg-surface-container-lowest
                                 text-body-md text-on-surface placeholder-on-surface-variant/50
                                 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition resize-none"
                          :class="errors.alamat ? 'border-error ring-1 ring-error' : ''"></textarea>
                <p x-show="errors.alamat" x-text="errors.alamat" class="mt-1 text-xs text-error"></p>
            </div>

            {{-- Info note --}}
            <div class="flex items-start gap-3 bg-primary-fixed/40 rounded-xl p-4">
                <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5" style="font-variation-settings:'FILL' 1;">info</span>
                <p class="text-label-md text-on-surface-variant">Data identitas disimpan secara rahasia dan hanya digunakan untuk keperluan pencatatan skrining klinis.</p>
            </div>

            {{-- Modal Footer --}}
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="button" @click="closeModal()"
                        class="flex-1 sm:flex-none px-6 h-12 rounded-xl border border-outline-variant text-on-surface-variant
                               text-label-md font-label-md hover:bg-surface-container-high transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    Kembali
                </button>
                <button type="submit"
                        class="flex-1 py-2 px-6 h-12 bg-primary text-on-primary rounded-xl font-button-text text-button-text
                               hover:bg-primary-container transition-all flex items-center justify-center gap-2
                               shadow-md hover:shadow-lg active:scale-95">
                    <span class="material-symbols-outlined">psychology</span>
                    Mulai Analisis
                </button>
            </div>
        </form>
    </div>
</div>
@endif

</div>
</div>

<script>
function screeningForm() {
    return {
        answered: 0,
        handleSubmit() {
            // Dipanggil setelah identitas terisi → submit form asli
            document.getElementById('screening-form').submit();
        },
        openIdentityModal() {
            const inputs = document.querySelectorAll('input[type=radio]:checked');
            if (inputs.length < 8) {
                alert('Harap jawab semua 8 pertanyaan sebelum melanjutkan.');
                return;
            }
            // Buka modal identitas
            window.dispatchEvent(new CustomEvent('open-identity-modal'));
        }
    }
}

function identityModal() {
    return {
        open: false,
        today: new Date().toISOString().split('T')[0],
        form: {
            nama: '',
            nik: '',
            no_hp: '',
            jenis_kelamin: '',
            tgl_lahir: '',
            umur: '',
            alamat: ''
        },
        errors: {},

        init() {
            window.addEventListener('open-identity-modal', () => {
                this.open = true;
                document.body.style.overflow = 'hidden';
            });
        },

        closeModal() {
            this.open = false;
            document.body.style.overflow = '';
        },

        hitungUmur() {
            if (!this.form.tgl_lahir) return;
            const today = new Date();
            const birth = new Date(this.form.tgl_lahir);
            let age = today.getFullYear() - birth.getFullYear();
            const m = today.getMonth() - birth.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
            this.form.umur = age >= 0 ? age : '';
        },

        validate() {
            this.errors = {};
            if (!this.form.nama.trim()) this.errors.nama = 'Nama lengkap wajib diisi.';
            if (!this.form.nik.match(/^\d{16}$/)) this.errors.nik = 'NIK harus 16 digit angka.';
            if (!this.form.no_hp.match(/^[0-9+\-\s]{8,15}$/)) this.errors.no_hp = 'Nomor HP tidak valid.';
            if (!this.form.jenis_kelamin) this.errors.jenis_kelamin = 'Pilih jenis kelamin.';
            if (!this.form.tgl_lahir) this.errors.tgl_lahir = 'Tanggal lahir wajib diisi.';
            if (!this.form.alamat.trim()) this.errors.alamat = 'Alamat wajib diisi.';
            return Object.keys(this.errors).length === 0;
        },

        submitAll() {
            if (!this.validate()) return;

            const mainForm = document.getElementById('screening-form');

            // Inject identity fields ke dalam form utama
            const fields = {
                nama: this.form.nama,
                nik: this.form.nik,
                no_hp: this.form.no_hp,
                jenis_kelamin: this.form.jenis_kelamin,
                tgl_lahir: this.form.tgl_lahir,
                umur: this.form.umur,
                alamat: this.form.alamat
            };

            Object.entries(fields).forEach(([key, val]) => {
                let input = mainForm.querySelector(`input[name="${key}"]`);
                if (!input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    mainForm.appendChild(input);
                }
                input.value = val;
            });

            mainForm.submit();
        }
    }
}
</script>
@endsection
