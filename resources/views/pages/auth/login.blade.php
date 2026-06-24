@extends('layouts.main')

@section('content')
<div class="pt-24 pb-stack-lg bg-background min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md px-gutter">
        
        {{-- Card Container --}}
        <div class="hs-card p-stack-md sm:p-stack-lg w-full">
            
            {{-- Header --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-primary-fixed rounded-2xl mb-4 text-primary shadow-sm">
                    <span class="material-symbols-outlined text-4xl" style="font-variation-settings:'FILL' 1;">shield_person</span>
                </div>
                <h1 class="text-headline-md font-headline-md text-on-surface mb-2">Selamat Datang</h1>
                <p class="text-body-md text-on-surface-variant">Akses dashboard kesehatan anda</p>
            </div>

            {{-- Error Alert --}}
            @if($errors->any())
                <div class="bg-error-container border border-error/50 rounded-xl p-4 mb-6 flex items-start gap-3">
                    <span class="material-symbols-outlined text-error flex-shrink-0" style="font-variation-settings:'FILL' 1;">error</span>
                    <div>
                        <p class="text-label-md text-on-error-container font-medium">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            {{-- Login Form --}}
            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                
                {{-- Email --}}
                <div>
                    <label for="email" class="block text-label-md font-label-md text-on-surface mb-1.5">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline">mail</span>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-11 pr-4 py-3 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface
                                   focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-shadow"
                            placeholder="nama@email.com">
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label for="password" class="block text-label-md font-label-md text-on-surface">Password</label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline">lock</span>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="w-full pl-11 pr-4 py-3 bg-surface border border-outline-variant rounded-xl text-body-md text-on-surface
                                   focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-shadow"
                            placeholder="••••••••">
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit" class="hs-btn-primary w-full justify-center text-button-text h-12 shadow-sm">
                        <span class="material-symbols-outlined">login</span>
                        Masuk ke sistem
                    </button>
                </div>


            </form>
        </div>

    </div>
</div>
@endsection
