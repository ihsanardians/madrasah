<nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm border-b border-emerald-100 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <a href="{{ url('/') }}" class="flex-shrink-0 flex items-center gap-2" data-aos="fade-down" data-aos-duration="800">
                <div class="w-10 h-10 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">M</div>
                <span class="font-bold text-xl text-emerald-900 tracking-tight">Baiturrahim</span>
            </a>
            
            <div class="hidden md:flex space-x-8 items-center" data-aos="fade-down" data-aos-duration="800" data-aos-delay="100">
                <a href="{{ url('/') }}" class="transition-colors {{ request()->is('/') ? 'text-emerald-600 font-bold border-b-2 border-emerald-600 pb-1' : 'text-slate-600 hover:text-emerald-600 font-medium' }}">Beranda</a>
                
                <a href="{{ url('/#profil') }}" class="text-slate-600 hover:text-emerald-600 font-medium transition-colors">Profil</a>
                <a href="{{ url('/#kontak') }}" class="text-slate-600 hover:text-emerald-600 font-medium transition-colors">Kontak</a>
                
                <a href="{{ url('/ppdb') }}" class="px-4 py-2 rounded-lg transition-all duration-300 font-semibold {{ request()->is('ppdb') ? 'bg-emerald-600 text-white shadow-md' : 'bg-emerald-100 text-emerald-700 hover:bg-emerald-600 hover:text-white' }}">PPDB Online</a>
            </div>

            <div class="hidden md:flex" data-aos="fade-down" data-aos-duration="800" data-aos-delay="200">
                <a href="{{ route('login') }}" class="px-5 py-2.5 bg-emerald-50 text-emerald-700 font-semibold rounded-full hover:bg-emerald-600 hover:text-white transition-all duration-300 shadow-sm hover:shadow-emerald-200">
                    Masuk Sistem
                </a>
            </div>

            <div class="md:hidden flex items-center">
                <button class="text-emerald-900 hover:text-emerald-600 focus:outline-none">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>