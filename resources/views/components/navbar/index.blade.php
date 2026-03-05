<nav x-data="{ scrolled: false, mobileMenuOpen: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="{ 'bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-100': scrolled, 'bg-transparent': !scrolled }"
     class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex shrink-0 items-center">
                <a href="/" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-gradient-to-tr from-teal-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-teal-500/30 group-hover:shadow-teal-500/50 transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                        </svg>
                    </div>
                    <span class="font-bold text-xl text-slate-800 tracking-tight">TBC<span class="text-teal-600">Detect</span></span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-slate-600 hover:text-teal-600 font-medium transition-colors">Beranda</a>
                <a href="#fitur" class="text-slate-600 hover:text-teal-600 font-medium transition-colors">Fitur</a>
                <a href="#cara-kerja" class="text-slate-600 hover:text-teal-600 font-medium transition-colors">Cara Kerja</a>
                <a href="#tentang" class="text-slate-600 hover:text-teal-600 font-medium transition-colors">Tentang TBC</a>
            </div>

            <!-- Action Buttons -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="/login" class="text-slate-600 hover:text-teal-600 font-medium transition-colors">Masuk</a>
                <a href="/detection" class="bg-slate-900 hover:bg-teal-600 text-white px-5 py-2.5 rounded-full font-medium transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg shadow-slate-900/20 hover:shadow-teal-600/30">
                    Mulai Deteksi
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600 hover:text-slate-900 focus:outline-none p-2">
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden absolute top-20 left-0 w-full bg-white border-b border-gray-100 shadow-lg"
         style="display: none;">
        <div class="px-4 pt-2 pb-6 space-y-2">
            <a href="/" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:text-teal-600 hover:bg-teal-50">Beranda</a>
            <a href="#fitur" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:text-teal-600 hover:bg-teal-50">Fitur</a>
            <a href="#cara-kerja" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:text-teal-600 hover:bg-teal-50">Cara Kerja</a>
            <a href="#tentang" class="block px-3 py-2.5 rounded-lg text-base font-medium text-slate-700 hover:text-teal-600 hover:bg-teal-50">Tentang TBC</a>
            <div class="pt-4 mt-2 border-t border-gray-100 flex flex-col gap-3">
                <a href="/login" class="block w-full text-center px-4 py-3 rounded-xl border border-gray-200 text-slate-700 font-medium hover:bg-gray-50">Masuk</a>
                <a href="/detection" class="block w-full text-center px-4 py-3 rounded-xl bg-slate-900 text-white font-medium hover:bg-teal-600">Mulai Deteksi Sekarang</a>
            </div>
        </div>
    </div>
</nav>
