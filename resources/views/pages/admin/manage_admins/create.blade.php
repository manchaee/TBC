@extends('layouts.admin')

@section('content')

<div class="mb-8">
    <nav class="flex items-center gap-2 text-label-md text-on-surface-variant mb-4">
        <a href="{{ route('admin.manage_admins.index') }}" class="hover:text-primary transition-colors">Kelola Admin</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-primary font-medium">Tambah Admin</span>
    </nav>
    <h1 class="text-headline-md font-headline-md text-on-surface flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-3xl">person_add</span>
        Tambah Admin Baru
    </h1>
    <p class="text-body-md text-on-surface-variant">Buat kredensial admin baru untuk dapat mengelola sistem skrining TBCDetect.</p>
</div>

<div class="max-w-2xl bg-surface border border-outline-variant rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
        <h3 class="text-label-md font-semibold text-on-surface uppercase tracking-wider">Formulir Kredensial Admin</h3>
    </div>
    
    <form action="{{ route('admin.manage_admins.store') }}" method="POST" class="p-6 space-y-6">
        @csrf

        {{-- Username --}}
        <div>
            <label for="username" class="block text-label-md font-label-md text-on-surface mb-2">Username <span class="text-error">*</span></label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                    <span class="material-symbols-outlined">person</span>
                </div>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus
                       class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all @error('username') border-error @enderror"
                       placeholder="Contoh: ahmad_admin">
            </div>
            @error('username')
                <p class="text-sm text-error mt-1 flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-label-md font-label-md text-on-surface mb-2">Email Address <span class="text-error">*</span></label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                    <span class="material-symbols-outlined">mail</span>
                </div>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all @error('email') border-error @enderror"
                       placeholder="nama@email.com">
            </div>
            @error('email')
                <p class="text-sm text-error mt-1 flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-label-md font-label-md text-on-surface mb-2">Password <span class="text-error">*</span></label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                    <span class="material-symbols-outlined">lock</span>
                </div>
                <input type="password" id="password" name="password" required
                       class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all @error('password') border-error @enderror"
                       placeholder="Minimal 8 karakter">
            </div>
            @error('password')
                <p class="text-sm text-error mt-1 flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">error</span>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-label-md font-label-md text-on-surface mb-2">Konfirmasi Password <span class="text-error">*</span></label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                    <span class="material-symbols-outlined">lock_reset</span>
                </div>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full pl-11 pr-4 py-2.5 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-all"
                       placeholder="Ketik ulang password">
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center gap-3 pt-4 border-t border-outline-variant">
            <a href="{{ route('admin.manage_admins.index') }}" class="hs-btn-secondary px-5 py-2.5 h-auto text-sm">
                Batal
            </a>
            <button type="submit" class="hs-btn-primary px-6 py-2.5 h-auto text-sm flex items-center gap-2">
                <span class="material-symbols-outlined text-base">save</span>
                Simpan Admin
            </button>
        </div>
    </form>
</div>

@endsection
