@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <h1 class="text-headline-md font-headline-md text-on-surface mb-2 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1;">group</span>
        Data Pasien
    </h1>
    <p class="text-body-md text-on-surface-variant">Data pasien yang telah melakukan skrining TBC.</p>
</div>

{{-- Search --}}
<form method="GET" action="{{ route('admin.patients') }}">
<div class="bg-surface rounded-2xl border border-outline-variant shadow-sm p-4 mb-6 flex flex-col md:flex-row gap-4 items-center">
    <div class="relative w-full md:w-96">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <span class="material-symbols-outlined text-outline">search</span>
        </div>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama, NIK, atau no HP..."
               class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none">
    </div>
    <button type="submit" class="hs-btn-primary px-5 py-2.5 h-auto text-sm whitespace-nowrap">Cari</button>
</div>
</form>

{{-- Table --}}
<div class="bg-surface rounded-2xl border border-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
                <tr class="bg-surface-container-lowest border-b border-outline-variant">
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider w-12">No</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Pasien</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">NIK</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">No. HP</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Tgl Lahir / Umur</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Alamat</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider text-center">Diagnosis</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($patients as $patient)
                @php $isTB = $patient->diagnosis === 'Tuberkulosis'; @endphp
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">
                        {{ ($patients->currentPage() - 1) * $patients->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-sm font-bold text-on-primary-container shrink-0">
                                {{ strtoupper(substr($patient->nama, 0, 2)) }}
                            </div>
                            <div>
                                <p class="text-body-md font-bold text-on-surface">{{ $patient->nama }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $patient->jenis_kelamin_label }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface font-mono text-sm">{{ $patient->nik }}</td>
                    <td class="px-6 py-4 text-body-md text-on-surface">{{ $patient->no_hp }}</td>
                    <td class="px-6 py-4 text-body-md text-on-surface">
                        {{ \Carbon\Carbon::parse($patient->tgl_lahir)->format('d M Y') }}
                        <div class="text-xs text-on-surface-variant mt-0.5">{{ $patient->umur }} Tahun</div>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface max-w-[200px]">
                        <p class="truncate" title="{{ $patient->alamat }}">{{ $patient->alamat }}</p>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($isTB)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-error-container text-error border border-error/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-error"></span>Tuberkulosis
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-secondary-container text-secondary border border-secondary/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>Non Tuberkulosis
                        </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-3 block opacity-50">group_off</span>
                        <p class="text-body-lg font-medium">Belum ada data pasien.</p>
                        <p class="text-body-md mt-1">Data pasien yang melakukan skrining akan muncul di sini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($patients->total() > 0)
    <div class="px-6 py-4 border-t border-outline-variant flex items-center justify-between flex-wrap gap-3">
        <p class="text-sm text-on-surface-variant">
            Menampilkan <span class="font-medium text-on-surface">{{ $patients->firstItem() }}–{{ $patients->lastItem() }}</span>
            dari <span class="font-medium text-on-surface">{{ $patients->total() }}</span> pasien
        </p>
        <div>{{ $patients->links() }}</div>
    </div>
    @endif
</div>

@endsection
