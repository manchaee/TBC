@extends('layouts.admin')

@section('content')

<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div>
        <h1 class="text-headline-md font-headline-md text-on-surface mb-2 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1;">shield_person</span>
            Kelola Admin
        </h1>
        <p class="text-body-md text-on-surface-variant">Daftar pengguna yang memiliki hak akses administrator ke sistem TBCDetect.</p>
    </div>
    <div>
        <a href="{{ route('admin.manage_admins.create') }}" class="hs-btn-primary px-5 py-3 h-auto text-sm whitespace-nowrap shadow-sm hover:shadow-md flex items-center gap-2">
            <span class="material-symbols-outlined text-base">person_add</span>
            Tambah Admin Baru
        </a>
    </div>
</div>

{{-- Notification alerts --}}
@if(session('success'))
<div class="bg-success-container border border-success/20 rounded-xl p-4 mb-6 flex items-start gap-3 text-success">
    <span class="material-symbols-outlined flex-shrink-0" style="font-variation-settings:'FILL' 1;">check_circle</span>
    <div>
        <p class="text-label-md font-semibold text-on-success-container">{{ session('success') }}</p>
    </div>
</div>
@endif

@if(session('error'))
<div class="bg-error-container border border-error/20 rounded-xl p-4 mb-6 flex items-start gap-3 text-error">
    <span class="material-symbols-outlined flex-shrink-0" style="font-variation-settings:'FILL' 1;">error</span>
    <div>
        <p class="text-label-md font-semibold text-on-error-container">{{ session('error') }}</p>
    </div>
</div>
@endif

{{-- Search Bar --}}
<form method="GET" action="{{ route('admin.manage_admins.index') }}">
<div class="bg-surface rounded-2xl border border-outline-variant shadow-sm p-4 mb-6 flex flex-col md:flex-row gap-4 items-center">
    <div class="relative w-full md:w-96">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <span class="material-symbols-outlined text-outline">search</span>
        </div>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari username atau email..."
               class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none">
    </div>
    <button type="submit" class="hs-btn-primary px-5 py-2.5 h-auto text-sm whitespace-nowrap">Cari</button>
</div>
</form>

{{-- Table --}}
<div class="bg-surface rounded-2xl border border-outline-variant shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="bg-surface-container-lowest border-b border-outline-variant">
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider w-16 text-center">No</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Username</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Email Address</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider">Dibuat Pada</th>
                    <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-wider text-center w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($admins as $admin)
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-6 py-4 text-body-md text-on-surface-variant text-center">
                        {{ ($admins->currentPage() - 1) * $admins->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-sm font-bold text-on-primary-container shrink-0">
                                {{ strtoupper(substr($admin->username, 0, 2)) }}
                            </div>
                            <span class="text-body-md font-bold text-on-surface">{{ $admin->username }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface">{{ $admin->email }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-primary-container text-on-primary-container">
                            {{ ucfirst($admin->role) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-body-md text-on-surface-variant">
                        {{ $admin->created_at->format('d M Y H:i') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.manage_admins.edit', $admin->user_id) }}" 
                               class="w-9 h-9 rounded-full flex items-center justify-center border border-outline hover:bg-surface-container-high text-primary transition-colors"
                               title="Edit Admin">
                                <span class="material-symbols-outlined text-sm">edit</span>
                            </a>
                            
                            @if ($admin->user_id !== auth()->user()->user_id)
                            <form action="{{ route('admin.manage_admins.destroy', $admin->user_id) }}" method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-9 h-9 rounded-full flex items-center justify-center border border-error/30 hover:bg-error-container text-error transition-colors"
                                        title="Hapus Admin">
                                    <span class="material-symbols-outlined text-sm">delete</span>
                                </button>
                            </form>
                            @else
                            <span class="w-9 h-9 rounded-full flex items-center justify-center text-outline cursor-not-allowed"
                                  title="Anda tidak bisa menghapus diri sendiri">
                                <span class="material-symbols-outlined text-sm">lock</span>
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-3 block opacity-50">shield_person</span>
                        <p class="text-body-lg font-medium">Belum ada data admin.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($admins->total() > 0)
    <div class="px-6 py-4 border-t border-outline-variant flex items-center justify-between flex-wrap gap-3">
        <p class="text-sm text-on-surface-variant">
            Menampilkan <span class="font-medium text-on-surface">{{ $admins->firstItem() }}–{{ $admins->lastItem() }}</span>
            dari <span class="font-medium text-on-surface">{{ $admins->total() }}</span> administrator
        </p>
        <div>{{ $admins->links() }}</div>
    </div>
    @endif
</div>

@endsection
