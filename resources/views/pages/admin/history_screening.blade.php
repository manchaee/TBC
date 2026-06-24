@extends('layouts.admin')

@section('content')

<div class="mb-8 flex flex-col md:flex-row md:items-start justify-between gap-6">
    <div>
        <h1 class="text-headline-md font-headline-md text-on-surface mb-2 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1;">history</span>
            Riwayat Skrining
        </h1>
        <p class="text-body-md text-on-surface-variant">Seluruh hasil skrining tuberkulosis pasien dari database.</p>
    </div>
</div>

{{-- Search & Filter --}}
<form method="GET" action="{{ route('admin.history_screenings') }}">
<div class="bg-surface rounded-2xl border border-outline-variant shadow-sm p-5 mb-6 space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Search Input --}}
        <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                <span class="material-symbols-outlined">search</span>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama atau NIK..."
                   class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all">
        </div>

        {{-- Diagnosis Dropdown --}}
        <div>
            <select name="status" class="w-full py-2.5 px-4 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all">
                <option value="">Semua Diagnosis</option>
                <option value="Tuberkulosis" {{ request('status') === 'Tuberkulosis' ? 'selected' : '' }}>Tuberkulosis</option>
                <option value="Non Tuberkulosis" {{ request('status') === 'Non Tuberkulosis' ? 'selected' : '' }}>Non Tuberkulosis</option>
            </select>
        </div>

        {{-- Start Date --}}
        <div class="flex flex-col">
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="w-full py-2.5 px-4 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                   placeholder="Tanggal Mulai">
        </div>

        {{-- End Date --}}
        <div class="flex flex-col">
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                   class="w-full py-2.5 px-4 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                   placeholder="Tanggal Selesai">
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2 border-t border-outline-variant">
        {{-- Export Buttons --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.history_screenings.export_pdf', request()->query()) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-error-container text-error hover:bg-error/10 border border-error/20 rounded-xl font-medium text-sm transition-all shadow-sm">
                <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                Export PDF
            </a>
            <a href="{{ route('admin.history_screenings.export_excel', request()->query()) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-success-container text-success hover:bg-success/10 border border-success/20 rounded-xl font-medium text-sm transition-all shadow-sm">
                <span class="material-symbols-outlined text-sm">table_view</span>
                Export Excel
            </a>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.history_screenings') }}" class="hs-btn-secondary px-5 py-2.5 h-auto text-sm whitespace-nowrap">
                Reset
            </a>
            <button type="submit" class="hs-btn-primary px-6 py-2.5 h-auto text-sm whitespace-nowrap">
                Terapkan Filter
            </button>
        </div>
    </div>
</div>
</form>

{{-- Table --}}
<div class="bg-surface rounded-2xl border border-outline-variant shadow-sm overflow-hidden">

    <div class="bg-primary-container/30 px-6 py-3 border-b border-outline-variant flex items-center gap-3">
        <span class="material-symbols-outlined text-primary text-sm">info</span>
        <p class="text-sm text-on-surface-variant">
            Total <span class="font-bold text-on-surface">{{ $screenings->total() }}</span> data skrining.
            @if($screenings->total() > 0)
            Tuberkulosis: <span class="font-bold text-error">{{ $screenings->getCollection()->where('diagnosis', 'Tuberkulosis')->count() }}</span> dari halaman ini.
            @endif
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
                <tr class="bg-surface-container-lowest border-b border-outline-variant">
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider w-12">No</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Tanggal & Waktu</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Pasien</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">NIK</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider text-center">Gejala +</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Diagnosis</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse($screenings as $row)
                @php $isTB = $row->diagnosis === 'Tuberkulosis'; @endphp
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">
                        {{ ($screenings->currentPage() - 1) * $screenings->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface whitespace-nowrap">
                        {{ $row->created_at->format('d M Y') }}
                        <div class="text-xs text-on-surface-variant">{{ $row->created_at->format('H:i') }}</div>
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
                    <td class="px-6 py-4 text-body-md text-on-surface font-mono text-sm">{{ $row->nik }}</td>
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
                    <td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-3 block opacity-50">history</span>
                        <p class="text-body-lg font-medium">Belum ada data skrining.</p>
                        <p class="text-body-md mt-1">Data akan muncul setelah pasien melakukan skrining.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($screenings->total() > 0)
    <div class="px-6 py-4 border-t border-outline-variant flex items-center justify-between flex-wrap gap-3">
        <p class="text-sm text-on-surface-variant">
            Menampilkan <span class="font-medium text-on-surface">{{ $screenings->firstItem() }}–{{ $screenings->lastItem() }}</span>
            dari <span class="font-medium text-on-surface">{{ $screenings->total() }}</span> data
        </p>
        <div>{{ $screenings->links() }}</div>
    </div>
    @endif
</div>

@endsection
