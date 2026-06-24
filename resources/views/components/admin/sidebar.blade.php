{{-- Mobile sidebar backdrop --}}
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-inverse-surface/50 z-40 lg:hidden"
     @click="sidebarOpen = false"
     style="display: none;">
</div>

{{-- Sidebar --}}
<aside class="fixed inset-y-0 left-0 z-50 w-72 bg-surface border-r border-outline-variant flex flex-col transition-transform duration-300 ease-in-out lg:static lg:translate-x-0"
       :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
    
    {{-- Header --}}
    <div class="h-16 flex items-center px-6 border-b border-outline-variant shrink-0">
        <a href="/" class="text-xl font-bold text-primary flex items-center gap-2">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">health_and_safety</span>
            TBCDetect Admin
        </a>
    </div>

    {{-- Navigation --}}
    <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        
        <p class="px-3 text-xs font-bold text-outline uppercase tracking-wider mb-2 mt-2">Menu Utama</p>

        <a href="{{ route('admin.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors
                  {{ request()->routeIs('admin.index') ? 'bg-primary text-white' : 'text-on-surface hover:bg-surface-container' }}">
            <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.index') ? 'font-variation-settings:\'FILL\' 1;' : '' }}">dashboard</span>
            Dashboard
        </a>

        <a href="{{ route('admin.patients') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors
                  {{ request()->routeIs('admin.patients') ? 'bg-primary text-white' : 'text-on-surface hover:bg-surface-container' }}">
            <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.patients') ? 'font-variation-settings:\'FILL\' 1;' : '' }}">group</span>
            Data Pasien
        </a>

        <a href="{{ route('admin.history_screenings') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors
                  {{ request()->routeIs('admin.history_screenings') ? 'bg-primary text-white' : 'text-on-surface hover:bg-surface-container' }}">
            <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.history_screenings') ? 'font-variation-settings:\'FILL\' 1;' : '' }}">list_alt</span>
            Riwayat Skrining
        </a>

        <a href="{{ route('admin.manage_admins.index') }}" 
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors
                  {{ request()->routeIs('admin.manage_admins.*') ? 'bg-primary text-white' : 'text-on-surface hover:bg-surface-container' }}">
            <span class="material-symbols-outlined" style="{{ request()->routeIs('admin.manage_admins.*') ? 'font-variation-settings:\'FILL\' 1;' : '' }}">shield_person</span>
            Kelola Admin
        </a>
        
    </div>

    {{-- Footer/User --}}
    <div class="p-4 border-t border-outline-variant shrink-0 space-y-2">
        <div class="flex items-center gap-3 px-3 py-2 rounded-xl bg-surface-container-low border border-outline-variant">
            <div class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold shrink-0">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-on-surface truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-on-surface-variant truncate">Administrator</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-error font-medium
                           hover:bg-error-container transition-colors">
                <span class="material-symbols-outlined text-error">logout</span>
                Keluar
            </button>
        </form>
    </div>
</aside>
