@extends('layouts.main')

@section('content')
<!-- Hero Section -->
<section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
    <!-- Background Decorators -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-slate-50"></div>
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3">
            <div class="w-96 h-96 bg-teal-400/20 rounded-full blur-3xl"></div>
        </div>
        <div class="absolute bottom-0 left-0 translate-y-1/3 -translate-x-1/3">
            <div class="w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>
        </div>
        <!-- Grid Pattern -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTEgMWgydjJIMUMxeiIgZmlsbD0iIzAwMCIgZmlsbC1vcGFjaXR5PSIwLjAzIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiLz48L3N2Zz4=')] [mask-image:linear-gradient(to_bottom,white,transparent)] z-0"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-100/50 text-teal-700 text-sm font-semibold mb-6 border border-teal-200 backdrop-blur-sm">
                <span class="flex h-2 w-2 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                </span>
                Sistem Pakar Naive Bayes
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                Deteksi Dini TBC Lewat<br class="hidden md:block" /> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-500 to-blue-600">Gejala Klinis Anda</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-600 mb-10 leading-relaxed">
                Jawab beberapa pertanyaan singkat mengenai gejala yang Anda alami, dan biarkan algoritma cerdas kami memprediksi risiko Tuberkulosis (TBC) dalam hitungan detik.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('detection.index') }}" class="w-full sm:w-auto px-8 py-4 bg-slate-900 text-white rounded-full font-bold text-lg hover:bg-teal-600 hover:shadow-xl hover:shadow-teal-500/30 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    Mulai Skrining Sekarang
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
                <a href="#cara-kerja" class="w-full sm:w-auto px-8 py-4 bg-white text-slate-700 border border-slate-200 rounded-full font-bold text-lg hover:bg-slate-50 hover:border-slate-300 transition-all duration-300 flex items-center justify-center gap-2 group">
                    Pelajari Cara Kerja
                </a>
            </div>
            
            <div class="mt-12 pt-8 border-t border-slate-200/60 flex flex-wrap justify-center gap-8 md:gap-16 text-slate-500">
                <div class="flex flex-col items-center">
                    <span class="text-3xl font-bold text-slate-800">9 Parameter</span>
                    <span class="text-sm font-medium mt-1">Gejala Utama</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-3xl font-bold text-slate-800">< 1 Menit</span>
                    <span class="text-sm font-medium mt-1">Waktu Skrining</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="text-3xl font-bold text-slate-800">Cepat</span>
                    <span class="text-sm font-medium mt-1">Hasil Probabilitas</span>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Mockup Image -->
        <div class="mt-20 relative max-w-4xl mx-auto rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden border border-white/40 ring-1 ring-slate-900/5 group bg-white">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/5 to-transparent z-10 pointer-events-none"></div>
            <!-- Mockup Window Browser Bar -->
            <div class="bg-slate-100 border-b border-slate-200 px-4 py-3 flex items-center gap-2">
                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                <div class="w-3 h-3 rounded-full bg-green-400"></div>
                <div class="mx-auto bg-white border border-slate-200 rounded-md px-3 py-1 flex items-center w-1/2 justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <span class="text-xs text-slate-500 font-medium">tbcdetect.ai/symptom-check</span>
                </div>
            </div>
            <!-- Image content / placeholder -->
            <div class="p-8 md:p-12 bg-slate-50 relative overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-teal-400 to-blue-500 z-10"></div>
                
                <div class="mb-8">
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Kuesioner Deteksi TBC</h3>
                    <p class="text-slate-500 text-sm">Pilih Ya/Tidak berdasarkan gejala yang Anda rasakan selama 2 minggu terakhir.</p>
                </div>

                <div class="space-y-4">
                    <!-- Form Mockup Item 1 -->
                    <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-slate-200 shadow-sm">
                        <span class="text-slate-700 font-medium">1. Apakah Anda mengalami Batuk > 2 Minggu?</span>
                        <div class="flex gap-2">
                            <span class="px-3 py-1 bg-teal-50 text-teal-700 rounded-md border border-teal-200 text-sm font-medium">Ya</span>
                            <span class="px-3 py-1 bg-slate-100 text-slate-400 rounded-md border border-slate-200 text-sm font-medium">Tidak</span>
                        </div>
                    </div>
                    <!-- Form Mockup Item 2 -->
                    <div class="flex items-center justify-between p-4 bg-white rounded-xl border border-slate-200 shadow-sm">
                        <span class="text-slate-700 font-medium">2. Apakah Anda mengalami penurunan nafsu makan?</span>
                        <div class="flex gap-2">
                            <span class="px-3 py-1 bg-slate-100 text-slate-400 rounded-md border border-slate-200 text-sm font-medium">Ya</span>
                            <span class="px-3 py-1 bg-teal-50 text-teal-700 rounded-md border border-teal-200 text-sm font-medium">Tidak</span>
                        </div>
                    </div>
                    <!-- Mockup Button -->
                    <div class="pt-4">
                        <div class="w-full py-3 bg-slate-200 rounded-xl flex justify-center items-center gap-2 text-slate-400 font-medium">
                            <svg class="animate-spin h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses Algoritma Naive Bayes...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="fitur" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-sm font-bold text-teal-600 tracking-wider uppercase mb-2">Keunggulan Klasifikasi AI</h2>
            <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-6">Skrining Kesehatan Cerdas<br/>Tanpa Antre</h3>
            <p class="text-lg text-slate-600">
                Kami menerapkan metode Teorema Bayes yang memperhitungkan probabilitas setiap gejala untuk memberikan indikasi awal TBC yang komprehensif.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-100 hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 group">
                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-slate-900 mb-3">Evaluasi Gejala</h4>
                <p class="text-slate-600 leading-relaxed">
                    Kami mengevaluasi 9 gejala kunci mulai dari batuk berkepanjangan hingga keringat malam berdasarkan referensi klinis standar.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-100 hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 group">
                <div class="w-14 h-14 bg-teal-100 text-teal-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-slate-900 mb-3">Model Naive Bayes</h4>
                <p class="text-slate-600 leading-relaxed">
                    Menghitung nilai kepastian penyakit dari probabilitas gejala. Metode ini digunakan secara luas dalam *machine learning* klasifikasi medis.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-100 hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300 group">
                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-slate-900 mb-3">Privasi 100%</h4>
                <p class="text-slate-600 leading-relaxed">
                    Riwayat kuesioner Anda dienkripsi penuh dan diproses secara aman. Anda tidak perlu memberikan data pribadi yang sensitif untuk skrining.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How it works Section -->
<section id="cara-kerja" class="py-24 bg-slate-900 relative overflow-hidden">
    <!-- Dark bg decorations -->
    <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-teal-500/50 to-transparent"></div>
    <div class="absolute top-1/4 right-0 w-96 h-96 bg-teal-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-6">Cara Kerja Analisis Probabilitas</h2>
            <p class="text-lg text-slate-400">
                Tiga langkah sederhana untuk mengetahui tingkat persentase risiko TBC.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-12 relative">
            <!-- Connection Line -->
            <div class="hidden md:block absolute top-12 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-teal-500/0 via-teal-500/50 to-teal-500/0"></div>

            <!-- Step 1 -->
            <div class="relative flex flex-col items-center text-center">
                <div class="w-24 h-24 bg-slate-800 border-2 border-slate-700 text-white rounded-full flex items-center justify-center text-3xl font-bold mb-6 relative z-10 shadow-lg shadow-black/50">
                    1
                    <div class="absolute -right-2 -bottom-2 w-8 h-8 rounded-full bg-teal-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                </div>
                <h4 class="text-xl font-bold text-white mb-3">Isi Kuesioner Gejala</h4>
                <p class="text-slate-400">
                    Jawab pertanyaan Ya/Tidak terkait gejala-gejala yang Anda rasakan belakangan ini.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="relative flex flex-col items-center text-center">
                <div class="w-24 h-24 bg-slate-800 border-2 border-slate-700 text-white rounded-full flex items-center justify-center text-3xl font-bold mb-6 relative z-10 shadow-lg shadow-black/50">
                    2
                    <div class="absolute -right-2 -bottom-2 w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                </div>
                <h4 class="text-xl font-bold text-white mb-3">Sistem Menghitung</h4>
                <p class="text-slate-400">
                    Algoritma Naive Bayes akan mengkalkulasi probabilitas kondisi Anda dari bobot setiap gejala.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="relative flex flex-col items-center text-center">
                <div class="w-24 h-24 bg-slate-800 border-2 border-slate-700 text-white rounded-full flex items-center justify-center text-3xl font-bold mb-6 relative z-10 shadow-lg shadow-black/50">
                    3
                    <div class="absolute -right-2 -bottom-2 w-8 h-8 rounded-full bg-green-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h4 class="text-xl font-bold text-white mb-3">Hasil Prediksi Info</h4>
                <p class="text-slate-400">
                    Hasil klasifikasi keluar segera, menginformasikan kategori risiko Anda beserta anjuran tindakan selanjutnya.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-10 md:p-16 text-center relative overflow-hidden shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-teal-500/20 rounded-full blur-3xl -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/20 rounded-full blur-3xl -ml-20 -mb-20"></div>
            
            <div class="relative z-10">
                <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6">Jangan Abaikan Batuk Anda!</h2>
                <p class="text-lg md:text-xl text-slate-300 mb-10 max-w-2xl mx-auto">
                    Deteksi lebih awal memberikan peluang yang jauh lebih besar untuk kesembuhan. Ikuti kuesioner singkat kami sekarang secara gratis.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('detection.index') }}" class="px-8 py-4 bg-teal-500 text-white rounded-full font-bold text-lg hover:bg-teal-400 transition-colors shadow-lg shadow-teal-500/30">
                        Cek Gejala Saya Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection