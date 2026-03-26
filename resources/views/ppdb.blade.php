<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru - Madrasah Kita</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

    @include('partials.navbar')

    <section class="pt-32 pb-24 bg-white min-h-screen relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center mb-12" data-aos="fade-up" data-aos-duration="1000">
                <h2 class="text-sm text-emerald-600 font-bold tracking-widest uppercase mb-2">Pendaftaran Online</h2>
                <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Penerimaan Siswa Baru</h3>
                <p class="text-slate-600">Silakan isi formulir di bawah ini dengan data yang sebenar-benarnya sesuai dengan Kartu Keluarga.</p>
            </div>

            @php $status_ppdb = 'buka'; @endphp

            @if($status_ppdb == 'buka')
            @if(session('success'))
                <div class="mb-8 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-6 flex items-start gap-4" data-aos="fade-down">
                    <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold">Pendaftaran Berhasil!</h4>
                        <p class="mt-1">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-8 bg-red-50 border border-red-200 text-red-800 rounded-2xl p-6 flex items-start gap-4" data-aos="fade-down">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold">Mohon Periksa Kembali Form Anda</h4>
                        <ul class="mt-1 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-3xl p-8 md:p-12 border border-slate-200 shadow-xl shadow-slate-100" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                <form action="{{ route('ppdb.store') }}" method="POST" class="space-y-8">
                    @csrf 
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">NISN / No. Induk Sebelumnya <span class="text-red-500">*</span></label>
                            <input type="text" name="no_induk" value="{{ old('no_induk') }}" required minlength="10" maxlength="20" pattern="[0-9]+" title="Hanya angka yang diperbolehkan" 
                                class="w-full px-4 py-3 rounded-xl border @error('no_induk') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors" 
                                placeholder="Masukkan Angka NISN">
                            @error('no_induk')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">NIK (Sesuai KK) <span class="text-red-500">*</span></label>
                            <input type="text" name="NIK" value="{{ old('NIK') }}" required minlength="16" maxlength="16" pattern="[0-9]{16}" title="NIK wajib 16 digit angka" 
                                class="w-full px-4 py-3 rounded-xl border @error('NIK') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors" 
                                placeholder="Masukkan 16 Digit Angka NIK">
                            @error('NIK')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="100" 
                                class="w-full px-4 py-3 rounded-xl border @error('nama') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors" 
                                placeholder="Nama Lengkap Siswa">
                            @error('nama')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required maxlength="50" 
                                class="w-full px-4 py-3 rounded-xl border @error('tempat_lahir') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors" 
                                placeholder="Kota/Kabupaten">
                            @error('tempat_lahir')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required 
                                class="w-full px-4 py-3 rounded-xl border @error('tgl_lahir') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                            @error('tgl_lahir')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <div class="flex gap-6">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin') == 'L' ? 'checked' : '' }} required class="w-5 h-5 text-emerald-600 focus:ring-emerald-500 border-slate-300">
                                    <span class="ml-2 text-slate-700">Laki-laki</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin') == 'P' ? 'checked' : '' }} required class="w-5 h-5 text-emerald-600 focus:ring-emerald-500 border-slate-300">
                                    <span class="ml-2 text-slate-700">Perempuan</span>
                                </label>
                            </div>
                            @error('jenis_kelamin')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Ayah Kandung <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}" required maxlength="100" 
                                class="w-full px-4 py-3 rounded-xl border @error('nama_ayah') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                            @error('nama_ayah')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Ibu Kandung <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}" required maxlength="100" 
                                class="w-full px-4 py-3 rounded-xl border @error('nama_ibu') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                            @error('nama_ibu')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Lengkap (Jalan/Dusun/RT/RW) <span class="text-red-500">*</span></label>
                            <textarea name="alamat" required rows="3" 
                                class="w-full px-4 py-3 rounded-xl border @error('alamat') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Desa / Kelurahan <span class="text-red-500">*</span></label>
                            <input type="text" name="desa" value="{{ old('desa') }}" required maxlength="50" 
                                class="w-full px-4 py-3 rounded-xl border @error('desa') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                            @error('desa')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kecamatan <span class="text-red-500">*</span></label>
                            <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" required maxlength="50" 
                                class="w-full px-4 py-3 rounded-xl border @error('kecamatan') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                            @error('kecamatan')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kabupaten / Kota <span class="text-red-500">*</span></label>
                            <input type="text" name="kabupaten" value="{{ old('kabupaten') }}" required maxlength="50" 
                                class="w-full px-4 py-3 rounded-xl border @error('kabupaten') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                            @error('kabupaten')
                                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="pt-6 border-t border-slate-200">
                        <button type="submit" class="w-full md:w-auto px-8 py-4 bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Kirim Formulir Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
            @else
            <div class="bg-red-50 text-center rounded-3xl p-12 border border-red-100 max-w-2xl mx-auto" data-aos="zoom-in" data-aos-duration="800">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <h4 class="text-2xl font-bold text-slate-900 mb-4">Pendaftaran Sedang Ditutup</h4>
                <p class="text-slate-600">Mohon maaf, gelombang penerimaan peserta didik baru saat ini sedang tidak aktif. Silakan hubungi kontak madrasah untuk informasi jadwal pendaftaran selanjutnya.</p>
            </div>
            @endif

        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ once: true, offset: 50 });</script>
</body>
</html>