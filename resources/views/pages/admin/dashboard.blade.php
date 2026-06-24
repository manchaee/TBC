@extends('layouts.admin')

@section('content')

{{-- Metrics Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

    {{-- Total Skrining --}}
    <div class="bg-surface rounded-2xl p-6 border border-outline-variant shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">monitoring</span>
        </div>
        <div>
            <p class="text-label-md font-bold text-on-surface-variant uppercase tracking-wide mb-1">Total Skrining</p>
            <h2 class="text-headline-lg font-headline-lg text-on-surface">{{ number_format($totalSkrining) }}</h2>
        </div>
    </div>

    {{-- Tuberkulosis --}}
    <div class="bg-surface rounded-2xl p-6 border border-outline-variant shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">coronavirus</span>
        </div>
        <div>
            <p class="text-label-md font-bold text-on-surface-variant uppercase tracking-wide mb-1">Tuberkulosis</p>
            <h2 class="text-headline-lg font-headline-lg text-on-surface">{{ number_format($totalTB) }}</h2>
            @if($totalSkrining > 0)
            <p class="text-xs text-on-surface-variant mt-0.5">
                {{ round($totalTB / $totalSkrining * 100, 1) }}% dari total
            </p>
            @endif
        </div>
    </div>

    {{-- Non Tuberkulosis --}}
    <div class="bg-surface rounded-2xl p-6 border border-outline-variant shadow-sm flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">health_metrics</span>
        </div>
        <div>
            <p class="text-label-md font-bold text-on-surface-variant uppercase tracking-wide mb-1">Non Tuberkulosis</p>
            <h2 class="text-headline-lg font-headline-lg text-on-surface">{{ number_format($totalNonTB) }}</h2>
            @if($totalSkrining > 0)
            <p class="text-xs text-on-surface-variant mt-0.5">
                {{ round($totalNonTB / $totalSkrining * 100, 1) }}% dari total
            </p>
            @endif
        </div>
    </div>

</div>

{{-- Recent Screenings Table --}}
<div class="bg-surface rounded-2xl border border-outline-variant shadow-sm overflow-hidden">
    <div class="p-6 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-headline-sm font-bold text-on-surface">Riwayat Skrining Terbaru</h2>
            <p class="text-label-md text-on-surface-variant mt-1">Menampilkan 5 data skrining terakhir masuk ke sistem.</p>
        </div>
        <a href="{{ route('admin.history_screenings') }}" class="hs-btn-secondary text-sm h-10 px-4 whitespace-nowrap">
            Lihat Semua
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-lowest border-b border-outline-variant">
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Pasien</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">NIK</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Gejala Positif</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Status Prediksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($recentSkrining as $row)
                @php $isTB = $row->diagnosis === 'Tuberkulosis'; @endphp
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-body-md text-on-surface whitespace-nowrap">
                        {{ $row->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-xs font-bold text-on-primary-container shrink-0">
                                {{ strtoupper(substr($row->nama, 0, 2)) }}
                            </div>
                            <div>
                                <span class="text-body-md font-medium text-on-surface block">{{ $row->nama }}</span>
                                <span class="text-xs text-on-surface-variant">{{ $row->jenis_kelamin_label }}, {{ $row->umur }} thn</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface font-mono text-sm">
                        {{ $row->nik }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-sm
                            {{ $isTB ? 'bg-error-container text-error' : 'bg-secondary-container text-secondary' }}">
                            {{ $row->total_gejala_positif }}
                        </span>
                        <span class="text-xs text-outline ml-1">/ 8</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($isTB)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-error-container text-error border border-error/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                            Tuberkulosis
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-secondary-container text-secondary border border-secondary/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                            Non Tuberkulosis
                        </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-3 block opacity-50">history</span>
                        <p class="text-body-lg font-medium">Belum ada data skrining.</p>
                        <p class="text-body-md mt-1">Data akan muncul setelah pasien melakukan skrining.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
