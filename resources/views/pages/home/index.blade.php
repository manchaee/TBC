@extends('layouts.main')

@section('content')
<div class="pt-16">

{{-- ═══════════════════════════════════════════════════════════
     HERO SECTION – exact from Stitch "Halaman Utama - Skrining TBC"
════════════════════════════════════════════════════════════════ --}}
<section class="relative bg-surface-container-low py-stack-lg overflow-hidden">
    <div class="max-w-[1200px] mx-auto px-gutter grid grid-cols-1 md:grid-cols-2 gap-stack-lg items-center relative z-10">

        {{-- Left: text --}}
        <div class="flex flex-col gap-stack-md">
            <span class="inline-flex bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-md font-label-md w-fit">
                Kesehatan Paru Prioritas Kami
            </span>
            <h1 class="text-headline-lg font-headline-lg text-on-background">
                Lindungi Diri dan Keluarga dari Bahaya Tuberkulosis
            </h1>
            <p class="text-body-lg font-body-lg text-on-surface-variant max-w-lg">
                Lakukan deteksi dini dengan screening kesehatan digital yang cepat, akurat, dan terpercaya secara gratis.
            </p>
            <div class="flex flex-wrap gap-4 mt-4">
                <a href="{{ route('detection.index') }}"
                   class="bg-primary text-on-primary px-8 py-4 rounded-lg font-button-text text-button-text flex items-center gap-2 shadow-sm hover:shadow-md transition-shadow">
                    Mulai Screening Sekarang
                    <span class="material-symbols-outlined">arrow_forward</span>
                </a>
                <a href="#tentang"
                   class="border border-outline text-primary px-8 py-4 rounded-lg font-button-text text-button-text hover:bg-surface-container transition-colors">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        {{-- Right: image + badge --}}
        <div class="relative">
            <div class="rounded-xl overflow-hidden shadow-xl aspect-[4/3] bg-surface-container-highest">
                <img alt="Medical Screening"
                     class="w-full h-full object-cover"
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8z3OXy0_qWZ0qet3GAiF2D9kj1I-AzVh1z6Yd3QV9RbN7aW6JZtZLpNGytum6NXuKi0Dm6PKJaZuktzrQdFX7QpIUk4-yzoOObVSM8WwcfgqkJRZhPOGSIF04Tcv-2B-79bU_WzSyjY_WcT8BDhyhd19OxMDxmTTx0ijBefwdpqhmmucMhz_Y5MoJkKgmg7YvYgDWJPfpiK_47yyqa89FvEGBJ3Hf53e5bMn9x1OTkuUHdzogCzNqHcOcLnlrfwYTWmDufACBScs"/>
            </div>
            <div class="absolute -bottom-6 -left-6 bg-surface p-4 rounded-lg shadow-lg border border-outline-variant flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary">verified</span>
                </div>
                <div>
                    <p class="font-bold text-on-surface">Terverifikasi Klinis</p>
                    <p class="text-label-md text-on-surface-variant">Sesuai Standar Kemenkes</p>
                </div>
            </div>
        </div>
    </div>
    <div class="absolute top-0 right-0 w-1/3 h-full bg-primary-container/5 -z-0 rounded-l-full blur-3xl"></div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     SECTION 1: Apa itu Tuberkulosis?
════════════════════════════════════════════════════════════════ --}}
<section id="tentang" class="py-stack-lg bg-surface">
    <div class="max-w-[1200px] mx-auto px-gutter">
        <div class="flex flex-col md:flex-row gap-stack-lg items-center">

            <div class="w-full md:w-1/2 rounded-xl overflow-hidden border border-outline-variant">
                <img alt="Tuberkulosis Definition"
                     class="w-full h-full object-cover"
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuB5K4UCrfPvEvMIYID_cRH575SSUDg1fUg1KrhQzqt2VM3AIKtgkfJ3j4JjxvE1k38sdIYrvFF4hk39CkDkk12rvk_y295P8tQL5GiX4uHP6i_nG7RSwA1AnPbIYG6QADEA70qsakfZkA_uMV8yQmeFe04G1ktlNdzu8gPPGba_PZJ7G2FFTpCFU7I1sUtjNfxwp4pgdMmXjm3ZZ0MygyirdSd-6dSMzDOsM6jPlNSo4T4D__2OK1eSawXeVl6oL5JS_dKuZKbH9nY"/>
            </div>

            <div class="w-full md:w-1/2 space-y-stack-md">
                <h2 class="text-headline-md font-headline-md text-primary">Apa itu Tuberkulosis (TBC)?</h2>
                <div class="w-20 h-1 bg-secondary rounded-full"></div>
                <p class="text-body-md font-body-md text-on-surface-variant leading-relaxed">
                    Tuberkulosis, atau sering disingkat TBC, adalah penyakit menular yang disebabkan oleh bakteri
                    <i class="italic text-on-primary-fixed-variant">Mycobacterium tuberculosis</i>. Meskipun paling sering menyerang paru-paru,
                    TBC juga dapat menginfeksi organ tubuh lain seperti tulang, ginjal, dan selaput otak.
                </p>
                <p class="text-body-md font-body-md text-on-surface-variant leading-relaxed">
                    TBC menyebar melalui udara (droplet) ketika penderita batuk atau bersin. Dengan penanganan yang tepat
                    dan disiplin dalam pengobatan, TBC merupakan penyakit yang dapat disembuhkan sepenuhnya.
                </p>
                <div class="bg-surface-container-low p-6 rounded-lg border-l-4 border-primary">
                    <p class="font-bold text-on-surface italic">
                        "TBC bukan penyakit keturunan atau guna-guna. Penyakit ini disebabkan oleh bakteri dan dapat diobati hingga tuntas."
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     SECTION 2: Gejala Tuberkulosis
════════════════════════════════════════════════════════════════ --}}
<section class="py-stack-lg bg-surface-container-lowest">
    <div class="max-w-[1200px] mx-auto px-gutter">

        <div class="text-center mb-stack-lg">
            <h2 class="text-headline-md font-headline-md text-on-background">Kenali Gejala Tuberkulosis</h2>
            <p class="text-body-md font-body-md text-on-surface-variant mt-2 max-w-2xl mx-auto">
                Waspadai tanda-tanda awal infeksi TBC pada tubuh anda. Segera lakukan screening jika anda mengalami salah satu gejala berikut.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- Symptom Card 1 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">cognition_2</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Batuk ≥ 2 minggu</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Batuk yang tidak kunjung sembuh selama lebih dari 2 minggu.</p>
            </div>

            {{-- Symptom Card 2 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">no_food</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Nafsu makan menurun</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Nafsu makan menurun merupakan berkurangnya keinginan untuk makan.</p>
            </div>

            {{-- Symptom Card 3 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">monitor_weight</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Berat badan menurun</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Penurunan berat badan yang signifikan tanpa sebab yang jelas.</p>
            </div>

            {{-- Symptom Card 4 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">battery_low</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Lemah, letih dan lesu</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Kelelahan dan penurunan energi yang terjadi secara terus-menerus tanpa sebab yang jelas.</p>
            </div>

            {{-- Symptom Card 5 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">water_drop</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Berkeringat dimalam hari tanpa kegiatan fisik</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Berkeringat di malam hari yang berlebihan meskipun suhu ruangan normal atau dingin.</p>
            </div>

            {{-- Symptom Card 6 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">thermometer</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Deman meriang hilang timbul tanpa sebab</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Demam ringan yang datang dan pergi tanpa penyebab yang jelas.</p>
            </div>

            {{-- Symptom Card 7 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">bloodtype</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Batuk berdahak dan berdarah</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Batuk yang mengeluarkan dahak atau batuk darah.</p>
            </div>

            {{-- Symptom Card 8 --}}
            <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">pulmonology</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Sesak nafas</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">Sesak napas merupakan suatu kondisi kesulitan bernapas dan dada terasa sesak.</p>
            </div>      
        </div>
        <div class="bg-surface p-6 rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all group mt-10">
                <div class="w-12 h-12 bg-primary-container rounded-lg flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-on-primary">coronavirus</span>
                </div>
                <h3 class="font-bold text-on-surface mb-2">Segala bentuk batuk (berdahak atau tidak berdahak) tanpa  melihat durasi dan disertai gejala atau tanda tambahan lainnya.</h3>
                <p class="text-label-md text-on-surface-variant leading-tight">
                    Batuk tanpa melihat durasi, baik berdahak maupun tidak, serta dapat disertai gejala penyerta lainnya.
                </p>
            </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     SECTION 3: Faktor Risiko
════════════════════════════════════════════════════════════════ --}}
<section class="py-stack-lg bg-surface">
    <div class="max-w-[1200px] mx-auto px-gutter">
        <div class="grid grid-cols-1 gap-stack-lg items-center">

            {{-- Left: risk list --}}
            <div class="order-2 lg:order-1">
                <h2 class="text-headline-md font-headline-md text-on-background mb-stack-md">Faktor Risiko Tuberkulosis</h2>
                <p class="text-body-md font-body-md text-on-surface-variant mb-stack-md">
                    Siapa saja bisa tertular TBC, namun beberapa kelompok memiliki risiko yang lebih tinggi untuk terinfeksi.
                </p>
                <div class="space-y-4">

                    <div class="flex gap-4 items-start p-4 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-primary mt-1">groups</span>
                        <div>
                            <h4 class="font-bold text-on-surface">Orang yang kontak serumah dan kontak erat dengan pasien TBC</h4>
                            <p class="text-label-md text-on-surface-variant">Terdiri dari anggota keluarga, teman, rekan kerja, tetangga, atau orang lain yang sering berinteraksi dengan penderita TBC.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start p-4 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-primary mt-1">immunology</span>
                        <div>
                            <h4 class="font-bold text-on-surface">Orang dengan HIV (ODHIV)</h4>
                            <p class="text-label-md text-on-surface-variant">HIV melemahkan sistem kekebalan tubuh, sehingga membuat ODHIV lebih rentan terinfeksi TBC.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start p-4 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-primary mt-1">smoking_rooms</span>
                        <div>
                            <h4 class="font-bold text-on-surface">Perokok</h4>
                            <p class="text-label-md text-on-surface-variant">Perokok sangat rentan terkena tuberkulosis karena nikotin dan zat kimia lain di dalam rokok dapat melemahkan sistem kekebalan tubuh dan merusak paru-paru.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start p-4 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-primary mt-1">glucose</span>
                        <div>
                            <h4 class="font-bold text-on-surface">Orang dengan diabetes mellitus (DM)</h4>
                            <p class="text-label-md text-on-surface-variant">Diabetes dapat melemahkan sistem kekebalan tubuh, sehingga meningkatkan risiko terkena TBC.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start p-4 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-primary mt-1">family_restroom</span>
                        <div>
                            <h4 class="font-bold text-on-surface">Bayi, anak-anak dan lansia yang memiliki interaksi dengan pasien TBC</h4>
                            <p class="text-label-md text-on-surface-variant">Bayi dan anak-anak lebih rentan terhadap TBC karena sistem kekebalan tubuh mereka masih berkembang. Lansia juga lebih rentan karena sistem kekebalan tubuh mereka melemah seiring bertambahnya usia.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start p-4 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-primary mt-1">gavel</span>
                        <div>
                            <h4 class="font-bold text-on-surface">Warga Binaan Pemasyarakatan/Tunawisma/Pengungsi</h4>
                            <p class="text-label-md text-on-surface-variant">Warga binaan pemasyarakatan (WBP), tunawisma, dan pengungsi memiliki risiko lebih tinggi terkena TBC karena kondisi hunian yang padat dan sanitasi yang kurang baik.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start p-4 bg-white rounded-lg">
                        <span class="material-symbols-outlined text-primary mt-1">location_city</span>
                        <div>
                            <h4 class="font-bold text-on-surface">Populasi rentan dan marjinal (pemukiman kumuh-padat dan kumuh-miskin)</h4>
                            <p class="text-label-md text-on-surface-variant">Orang yang tinggal di pemukiman kumuh-padat dan kumuh-miskin memiliki risiko lebih tinggi terkena TBC karena kondisi hunian yang padat dan sanitasi yang kurang baik.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════
     CTA SECTION
════════════════════════════════════════════════════════════════ --}}
<section class="py-stack-lg px-gutter">
    <div class="max-w-[1000px] mx-auto bg-primary-container rounded-2xl p-8 md:p-12 text-center text-on-primary">
        <h2 class="text-headline-md font-headline-md mb-4">Jangan Tunggu Sampai Terlambat</h2>
        <p class="text-body-md font-body-md mb-8 opacity-90 max-w-xl mx-auto">
            Screening dini dapat menyelamatkan nyawa anda dan orang-orang tercinta. Hanya butuh 5 menit untuk mengetahui status kesehatan anda.
        </p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ route('detection.index') }}"
               class="bg-surface text-primary px-10 py-4 rounded-lg font-button-text text-button-text hover:bg-surface-dim transition-all shadow-lg">
                Mulai Screening Sekarang
            </a>
        </div>
    </div>
</section>

</div>
@endsection