<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPQ Baiturrahim</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

    @include('partials.navbar')

    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col-reverse lg:flex-row items-center gap-12 lg:gap-8">
                
                <div class="w-full lg:w-1/2 text-center lg:text-left" data-aos="fade-up" data-aos-duration="1000">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 font-medium text-sm mb-6">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        Pendaftaran Siswa Baru Telah Dibuka
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
                        Membangun Generasi <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-400">Cerdas & Berakhlak</span>
                    </h1>
                    <p class="text-lg text-slate-600 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Selamat datang di portal resmi Madrasah Kita. Kami berkomitmen memberikan pendidikan agama dan umum terbaik dengan lingkungan belajar yang modern, bersih, dan asri.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="#kontak" class="px-8 py-4 bg-emerald-600 text-white font-semibold rounded-full hover:bg-emerald-700 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-200 transition-all duration-300 text-center">
                            Hubungi Kami
                        </a>
                        <a href="#profil" class="px-8 py-4 bg-white text-slate-700 font-semibold rounded-full border-2 border-slate-200 hover:border-emerald-600 hover:text-emerald-600 transition-all duration-300 text-center">
                            Pelajari Profil
                        </a>
                    </div>
                </div>

                <div class="w-full lg:w-1/2 relative" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">
                    <div class="relative w-full aspect-square md:aspect-video lg:aspect-square max-w-lg mx-auto">
                        <div class="absolute inset-0 bg-gradient-to-tr from-emerald-200 to-teal-50 rounded-3xl transform rotate-3 scale-105 transition-transform duration-500 hover:rotate-6"></div>
                        <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=2070&auto=format&fit=crop" 
                             alt="Gedung Madrasah" 
                             class="absolute inset-0 w-full h-full object-cover rounded-3xl shadow-2xl animate-[bounce_4s_infinite]"
                             style="animation: floating 6s ease-in-out infinite;">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="profil" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up" data-aos-duration="1000">
                <h2 class="text-sm text-emerald-600 font-bold tracking-widest uppercase mb-2">Tentang Kami</h2>
                <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-6">
                    Profil Madrasah
                </h3>
                <p class="text-lg text-slate-600 leading-relaxed">
                    Berdiri sejak tahun 2016, Madrasah Kita terus berinovasi memadukan kurikulum nasional dan nilai-nilai keislaman untuk mencetak generasi yang unggul, adaptif, dan siap menghadapi era digital.
                </p>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                
                <div class="bg-white text-center rounded-3xl p-8 lg:p-12 border border-slate-100 hover:bg-emerald-50 hover:shadow-2xl hover:shadow-emerald-100/50 transition-all duration-300 group" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                    <div class="mx-auto w-16 h-16 bg-emerald-100 group-hover:bg-emerald-200 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-4">Visi</h4>
                    <p class="text-slate-600 leading-relaxed text-lg font-medium italic">
                        "Menjadi madrasah rujukan yang menghasilkan generasi beriman, bertakwa, berakhlak mulia, cerdas, terampil, dan peduli lingkungan."
                    </p>
                </div>

                <div class="bg-white flex flex-col items-center rounded-3xl p-8 lg:p-12 border border-slate-100 hover:bg-emerald-50 hover:shadow-2xl hover:shadow-emerald-100/50 transition-all duration-300 group" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="mx-auto w-16 h-16 bg-emerald-100 group-hover:bg-emerald-200 rounded-2xl flex items-center justify-center mb-8 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h4 class="text-2xl text-center font-bold text-slate-900 mb-6 w-full">Misi</h4>
                    <ul class="space-y-4 text-slate-600 text-left">
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-emerald-500 mr-3 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Menanamkan akidah Islam yang kuat dan pembiasaan ibadah harian.</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-emerald-500 mr-3 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Meningkatkan kualitas akademik melalui pembelajaran berbasis teknologi.</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-emerald-500 mr-3 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Mewujudkan lingkungan sekolah yang aman, hijau, dan toleran.</span>
                        </li>
                    </ul>
                </div>

            </div>
            
        </div>
    </section>
    
    <section id="kontak" class="py-24 bg-slate-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up" data-aos-duration="1000">
                <h2 class="text-sm text-emerald-600 font-bold tracking-widest uppercase mb-2">Hubungi Kami</h2>
                <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-6">Lokasi & Kontak</h3>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 bg-white rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                
                <div class="p-8 lg:p-12 flex flex-col justify-center space-y-8">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 mt-1">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="ml-6">
                            <h4 class="text-xl font-bold text-slate-900 mb-2">Alamat Madrasah</h4>
                            <p class="text-slate-600 leading-relaxed">Jl. Pendidikan No. 1, Kecamatan Makmur, Kabupaten Sejahtera, Kode Pos 12345</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 mt-1">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="ml-6">
                            <h4 class="text-xl font-bold text-slate-900 mb-2">Telepon / WhatsApp</h4>
                            <p class="text-slate-600 leading-relaxed">+62 812-3456-7890</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0 mt-1">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-6">
                            <h4 class="text-xl font-bold text-slate-900 mb-2">Email</h4>
                            <p class="text-slate-600 leading-relaxed">info@madrasahkita.sch.id</p>
                        </div>
                    </div>
                </div>

                <div class="h-96 lg:h-auto w-full bg-slate-200 relative">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6664270097626!2d106.8249641147689!3d-6.175392395529802!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1647833004312!5m2!1sid!2sid" class="absolute inset-0 w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true, // Animasi hanya berjalan sekali saat di-scroll
            offset: 50,
        });
    </script>
    <style>
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
    </style>
</body>
</html>