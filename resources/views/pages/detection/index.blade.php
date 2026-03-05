@extends('layouts.main')

@section('content')
<div class="pt-28 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">
                Kuesioner <span class="text-teal-600">Gejala Klinis</span>
            </h1>
            <p class="text-slate-600 text-lg max-w-2xl mx-auto">
                Jawab 9 pertanyaan di bawah ini dengan sejujur-jujurnya berdasarkan kondisi kesehatan Anda dalam 2 minggu terakhir.
            </p>
        </div>

        @if(session('detection_result'))
            <!-- Result Card -->
            <div class="mb-10 p-8 bg-white border border-slate-200 rounded-3xl shadow-xl shadow-slate-200/50 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500/10 rounded-full blur-2xl -mr-10 -mt-10"></div>
                <div class="relative z-10 text-center">
                    <h2 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-2">Hasil Prediksi Skrining AI</h2>
                    
                    @php
                        $status = session('detection_result')['status'];
                        $isHighRisk = str_contains(strtolower($status), 'tinggi');
                    @endphp

                    <div class="inline-flex items-center justify-center p-4 rounded-full mb-4 {{ $isHighRisk ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-500' }}">
                        @if($isHighRisk)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        @endif
                    </div>

                    <h3 class="text-3xl font-extrabold mb-2 {{ $isHighRisk ? 'text-red-600' : 'text-green-600' }}">
                        {{ $status }}
                    </h3>
                    
                    <div class="flex items-center justify-center gap-4 text-slate-600 mt-6 mb-8">
                        <div class="text-center px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="block text-sm text-slate-400 font-medium">Probabilitas</span>
                            <span class="text-2xl font-bold text-slate-800">{{ session('detection_result')['probability'] }}%</span>
                        </div>
                        <div class="text-center px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="block text-sm text-slate-400 font-medium">Gejala Positif</span>
                            <span class="text-2xl font-bold text-slate-800">{{ session('detection_result')['total_symptoms'] }}/9</span>
                        </div>
                    </div>

                    @if($isHighRisk)
                        <p class="text-slate-600 max-w-lg mx-auto bg-yellow-50 text-yellow-800 p-4 rounded-xl border border-yellow-200">
                            <strong>Saran:</strong> Terdapat indikasi gejala TBC. Segera periksakan diri Anda ke fasilitas kesehatan terdekat (Puskesmas/Rumah Sakit) untuk tes dahak lebih lanjut.
                        </p>
                    @else
                        <p class="text-slate-600 max-w-lg mx-auto bg-green-50 text-green-800 p-4 rounded-xl border border-green-200">
                            <strong>Saran:</strong> Kondisi Anda relatif aman dari indikasi klinis TBC. Jaga terus pola hidup sehat, makan bergizi, dan olahraga teratur.
                        </p>
                    @endif

                    <div class="mt-8">
                        <a href="{{ route('detection.index') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-full text-teal-700 bg-teal-100 hover:bg-teal-200 transition-colors">
                            Ulangi Skrining
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Action Form -->
            <div class="bg-white border border-slate-200 rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <span class="text-sm font-bold text-slate-500">Pertanyaan 1 - 9</span>
                </div>
                
                <form action="{{ route('detection.analyze') }}" method="POST" class="p-6 md:p-8">
                    @csrf
                    
                    @php
                        $symptoms = [
                            1 => 'Apakah Anda mengalami batuk lebih dari 2 minggu?',
                            2 => 'Apakah batuk Anda mengeluarkan dahak?',
                            3 => 'Apakah Anda mengalami batuk berdarah?',
                            4 => 'Apakah nafsu makan Anda terasa menurun drastis?',
                            5 => 'Apakah berat badan Anda menurun tanpa alasan yang jelas?',
                            6 => 'Apakah Anda merasa lemah, letih, atau lesu secara terus-menerus?',
                            7 => 'Apakah Anda sering berkeringat pada malam hari tanpa aktivitas fisik?',
                            8 => 'Apakah Anda mengalami demam atau meriang yang hilang timbul?',
                            9 => 'Apakah Anda sering merasa sesak napas?'
                        ];
                    @endphp

                    <div class="space-y-6">
                        @foreach($symptoms as $index => $question)
                            <div class="group">
                                <label for="symptom_{{ $index }}" class="block text-base font-medium text-slate-800 mb-2">
                                    {{ $index }}. {{ $question }}
                                </label>
                                <div class="relative">
                                    <select id="symptom_{{ $index }}" name="symptom_{{ $index }}" required
                                            class="block w-full rounded-xl border-slate-300 bg-slate-50 text-slate-700 py-3 pl-4 pr-10 focus:border-teal-500 focus:ring-teal-500 focus:bg-white transition-colors duration-200 appearance-none border group-hover:border-teal-300">
                                        <option value="" disabled selected>Pilih Jawaban...</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                                @error("symptom_{$index}")
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10 flex items-center justify-end gap-4 pt-6 border-t border-slate-100">
                        <button type="reset" class="px-6 py-3 bg-white text-slate-600 border border-slate-200 rounded-full font-bold hover:bg-slate-50 transition-colors">
                            Reset Form
                        </button>
                        <button type="submit" class="px-8 py-3 bg-teal-600 text-white rounded-full font-bold hover:bg-teal-700 shadow-lg shadow-teal-500/30 transition-all hover:-translate-y-0.5 group flex items-center gap-2">
                            Analisis Gejala
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        @endif

    </div>
</div>
@endsection
