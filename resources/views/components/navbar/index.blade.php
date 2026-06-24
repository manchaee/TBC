{{-- Navbar – Healthcare Precision design system --}}
<nav class="bg-surface border-b border-outline-variant fixed top-0 left-0 right-0 z-50" x-data="{ mobileOpen: false }"
    @scroll.window="$el.classList.toggle('shadow-md', window.scrollY > 10)">
    <div class="flex justify-between items-center h-16 px-gutter max-w-[1200px] mx-auto w-full">

        {{-- Brand --}}
        <a href="/" class="text-xl font-bold text-primary">
            TBCDetect
        </a>

        {{-- Desktop nav --}}
        <div class="hidden md:flex items-center space-x-8">

            {{-- Beranda --}}
            @if (request()->is('/') || request()->routeIs('home'))
                <a class="text-primary font-bold border-b-2 border-primary pb-1 text-base hover:text-primary transition-colors duration-200"
                    href="/">Beranda</a>
            @else
                <a class="text-on-surface-variant font-medium text-base hover:text-primary transition-colors duration-200"
                    href="/">Beranda</a>
            @endif

            {{-- Skrining --}}
            @if (request()->routeIs('detection.*'))
                <a class="text-primary font-bold border-b-2 border-primary pb-1 text-base hover:text-primary transition-colors duration-200"
                    href="{{ route('detection.index') }}">Skrining</a>
            @else
                <a class="text-on-surface-variant font-medium text-base hover:text-primary transition-colors duration-200"
                    href="{{ route('detection.index') }}">Skrining</a>
            @endif
        </div>

        {{-- CTA button --}}
        <div class="hidden md:flex items-center gap-4">
            @auth
                <div class="relative" x-data="{ userMenu: false }">
                    <button @click="userMenu = !userMenu" @click.away="userMenu = false"
                        class="flex items-center gap-2 text-on-surface hover:text-primary font-medium text-base transition-colors">
                        <span class="material-symbols-outlined"
                            style="font-variation-settings:'FILL' 1;">account_circle</span>
                        {{ Auth::user()->name }}
                        <span class="material-symbols-outlined text-sm transition-transform duration-200"
                            :class="userMenu ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="userMenu" style="display:none" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        class="absolute right-0 mt-3 w-56 bg-surface border border-outline-variant rounded-xl shadow-lg overflow-hidden py-1">
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}"
                                class="flex items-center gap-2 px-4 py-3 text-sm font-medium text-on-surface hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-sm">dashboard</span>
                                Dashboard Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex items-center gap-2 w-full text-left px-4 py-3 text-sm font-medium text-error hover:bg-error-container transition-colors">
                                <span class="material-symbols-outlined text-sm">logout</span>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="text-on-surface font-medium text-base hover:text-primary transition-colors duration-200 flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">login</span>
                    Login
                </a>
                <a href="{{ route('detection.index') }}"
                    class="bg-primary text-on-primary px-6 py-2.5 rounded-lg font-semibold text-base hover:bg-primary-container transition-all active:scale-95 shadow-sm">
                    Mulai Skrining
                </a>
            @endauth
        </div>

        {{-- Mobile hamburger --}}
        <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 text-on-surface-variant">
            <span x-show="!mobileOpen" class="material-symbols-outlined">menu</span>
            <span x-show="mobileOpen" class="material-symbols-outlined" style="display:none">close</span>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" class="md:hidden bg-surface border-b border-outline-variant"
        style="display:none;">
        <div class="px-gutter py-4 space-y-2">

            {{-- Beranda mobile --}}
            <a href="/"
                class="block py-2 text-base font-medium transition-colors
                      {{ request()->is('/') || request()->routeIs('home')
                          ? 'text-primary font-bold border-l-4 border-primary pl-3'
                          : 'text-on-surface-variant hover:text-primary' }}">
                Beranda
            </a>

            {{-- Skrining mobile --}}
            <a href="{{ route('detection.index') }}"
                class="block py-2 text-base font-medium transition-colors
                      {{ request()->routeIs('detection.*')
                          ? 'text-primary font-bold border-l-4 border-primary pl-3'
                          : 'text-on-surface-variant hover:text-primary' }}">
                Skrining
            </a>

            <a href="#tentang" class="block py-2 text-base font-medium text-on-surface-variant hover:text-primary">
                Tentang TBC
            </a>

            <a href="#kontak" class="block py-2 text-base font-medium text-on-surface-variant hover:text-primary">
                Kontak
            </a>

            <div class="pt-4 border-t border-outline-variant space-y-3">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.index') }}"
                            class="flex justify-center items-center gap-2 w-full bg-surface-container-high text-on-surface border border-outline-variant px-6 py-3 rounded-lg font-semibold text-base transition-colors hover:bg-surface-container">
                            <span class="material-symbols-outlined text-sm">dashboard</span>
                            Dashboard Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex justify-center items-center gap-2 w-full bg-error-container text-error px-6 py-3 rounded-lg font-semibold text-base transition-colors hover:bg-error/10">
                            <span class="material-symbols-outlined text-sm">logout</span>
                            Logout ({{ Auth::user()->name }})
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="flex justify-center items-center gap-2 w-full bg-surface text-primary border border-primary px-6 py-3 rounded-lg font-semibold text-base transition-colors hover:bg-primary-fixed">
                        <span class="material-symbols-outlined text-sm">login</span>
                        Login
                    </a>
                    <a href="{{ route('detection.index') }}"
                        class="block w-full text-center bg-primary text-on-primary px-6 py-3 rounded-lg font-semibold text-base shadow-sm">
                        Mulai Skrining
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
